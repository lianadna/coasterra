<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use App\Models\Category;
use App\Models\User;
use App\Support\ContentMailer;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

/**
 * Blog posts with an approval step.
 *
 * Users who can "publish blogs" (Admin, Editor) see every post and decide its
 * status. Everyone else with "manage blogs" (the Writer role) only sees their
 * own posts and can save a draft or submit it for review; a reviewer is
 * emailed, and the writer hears back when it is published or sent back.
 */
class BlogController extends CrudController
{
    protected function model(): string
    {
        return Blog::class;
    }

    protected function routeName(): string
    {
        return 'admin.blogs';
    }

    protected function label(): string
    {
        return 'Blog Post';
    }

    protected function with(): array
    {
        return ['author', 'category'];
    }

    private function canPublish(): bool
    {
        return (bool) request()->user()?->can('publish blogs');
    }

    protected function fields(): array
    {
        $publisher = $this->canPublish();

        $statusOptions = $publisher
            ? Blog::STATUSES
            : ['draft' => 'Save as draft', 'pending' => 'Submit for review'];

        $fields = [
            ['name' => 'image', 'label' => 'Cover', 'type' => 'image', 'rules' => ['nullable', 'image', 'max:4096']],
            ['name' => 'title', 'label' => 'Title', 'type' => 'text', 'rules' => ['required', 'string', 'max:255']],
            ['name' => 'category_id', 'label' => 'Category', 'type' => 'select', 'rules' => ['nullable', 'exists:categories,id'], 'half' => true,
                'relation' => ['model' => Category::class, 'label' => 'title', 'name' => 'category']],
        ];

        if ($publisher) {
            $fields[] = ['name' => 'user_id', 'label' => 'Author', 'type' => 'select', 'rules' => ['nullable', 'exists:users,id'], 'half' => true,
                'relation' => ['model' => User::class, 'label' => 'name', 'name' => 'author']];
        }

        $fields[] = ['name' => 'status', 'label' => 'Status', 'type' => 'select', 'half' => true,
            'rules' => ['required', 'in:'.implode(',', array_keys($statusOptions))],
            'options' => $statusOptions,
            'help' => $publisher
                ? 'Only "Published" posts appear on the website.'
                : 'A reviewer checks your post before it goes live.'];

        $fields[] = ['name' => 'description', 'label' => 'Content', 'type' => 'textarea', 'rules' => ['nullable', 'string'], 'rows' => 10, 'list' => false];

        $fields[] = ['name' => 'review_note', 'label' => 'Review note', 'type' => 'textarea', 'rows' => 3, 'list' => false,
            'rules' => ['nullable', 'string', 'max:2000'],
            'help' => $publisher
                ? 'Feedback for the writer, e.g. what to change before publishing.'
                : 'Feedback from the reviewer (read only for writers).'];

        return $fields;
    }

    /** Writers only see their own posts. */
    protected function scopeQuery(Builder $query): Builder
    {
        return $this->canPublish() ? $query : $query->where('user_id', request()->user()->id);
    }

    protected function authorizeRecord(Model $record): void
    {
        abort_unless($this->canPublish() || (int) $record->user_id === (int) request()->user()->id, 403);
    }

    public function store(Request $request)
    {
        $this->prepare($request);

        $response = parent::store($request);

        $this->notify(Blog::where('user_id', $request->input('user_id'))->latest('id')->first(), 'draft');

        return $response;
    }

    public function update(Request $request, int $id)
    {
        $before = Blog::find($id)?->status;
        $this->prepare($request, Blog::find($id));

        $response = parent::update($request, $id);

        $this->notify(Blog::find($id), $before);

        return $response;
    }

    /**
     * Default the author to whoever is writing, and keep writers inside
     * their lane: they can never set the author, publish, or edit the note.
     */
    private function prepare(Request $request, ?Blog $existing = null): void
    {
        if ($this->canPublish()) {
            $request->merge(['user_id' => $request->input('user_id') ?: ($existing?->user_id ?? $request->user()->id)]);

            return;
        }

        $request->merge([
            'user_id' => $existing?->user_id ?? $request->user()->id,
            'review_note' => $existing?->review_note,
        ]);
    }

    /**
     * Writers have no author field, so pin the author after validation.
     */
    protected function validated(Request $request, ?Model $record = null): array
    {
        $data = parent::validated($request, $record);

        if (! $this->canPublish()) {
            $data['user_id'] = $record?->user_id ?? $request->user()->id;
            $data['review_note'] = $record?->review_note;
        }

        return $data;
    }

    /** Email reviewers on submission, and the writer on a decision. */
    private function notify(?Blog $blog, ?string $before): void
    {
        if (! $blog || $blog->status === $before) {
            return;
        }

        if ($blog->status === 'pending') {
            ContentMailer::submitted($blog);
        } elseif (in_array($blog->status, ['published', 'rejected'], true) && (int) $blog->user_id !== (int) request()->user()->id) {
            ContentMailer::reviewed($blog);
        }
    }
}
