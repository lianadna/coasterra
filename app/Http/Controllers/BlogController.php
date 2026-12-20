<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Models\Category;
use App\Models\Event;
use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function blogDetails(?Blog $blog = null)
    {
        // Older links point at /blog-details with no id, so fall back to the
        // most recent post rather than 404.
        $blog ??= Blog::published()->with(['category', 'author'])->latest()->first();

        // Unpublished posts are only visible to staff (as a preview).
        abort_if($blog && ! $blog->isPublished() && ! auth()->user()?->can('manage blogs'), 404);

        return view('blog.blogDetails', [
            'blog' => $blog,
            'recentPosts' => Blog::published()->where('id', '!=', $blog?->id)->latest()->take(4)->get(),
            'categories' => Category::withCount(['blogs' => fn ($q) => $q->published()])->orderBy('title')->get(),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
        ]);
    }

    public function blogGrid(Request $request)
    {
        return view('blog.blogGrid', $this->listing($request),['events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),]);
    }

    public function blogStandard(Request $request)
    {
        return view('blog.blogStandard', $this->listing($request));
    }

    /**
     * Shared listing data for both blog layouts.
     */
    private function listing(Request $request): array
    {
        $query = Blog::published()->with(['category', 'author'])->latest();

        if ($categoryId = $request->query('category')) {
            $query->where('category_id', $categoryId);
        }

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where('title', 'like', "%{$search}%");
        }

        return [
            'blogs' => $query->paginate(9)->withQueryString(),
            'categories' => Category::withCount(['blogs' => fn ($q) => $q->published()])->orderBy('title')->get(),
            'recentPosts' => Blog::published()->latest()->take(4)->get(),
            'events' => Event::with(['camping', 'organizer'])
                ->orderByRaw('schedule IS NULL, schedule ASC')->get(),
            'activeCategory' => $categoryId,
            'search' => $search,
        ];
    }
}
