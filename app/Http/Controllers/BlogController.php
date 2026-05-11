<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use App\Http\Requests\BlogRequest;
use Illuminate\Support\Facades\Auth;

class BlogController extends Controller
{
    public function dashboard()
    {
        $count = Blog::where('user_id', Auth::id())->count();
        //SELECT COUNT(*) FROM blogs WHERE user_id = ?;
        session(['blog_count' => $count]);
        return view('home', compact('count'));
    }

    public function index()
    {
        $blogs = Blog::where('user_id', Auth::id())->latest()->get();
        //SELECT * FROM blogs WHERE user_id = ? ORDER BY created_at DESC;

        return view('blogs.index', compact('blogs'));
    }

    public function create()
    {
        return view('blogs.create');
    }

    public function store(BlogRequest $request)
    {
        $imageName = null;

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/blogs'), $imageName);
        }

        Blog::create([
            'user_id' => Auth::id(),
            'title' => $request->title,
            'description' => $request->description,
            'image' => $imageName,
        ]);
        //INSERT INTO blogs (...);

        session(['blog_count' => Blog::where('user_id', Auth::id())->count()]);
        return redirect()->route('blogs.index')->with('success', 'Blog created successfully.');
    }

    public function show($id)
    {
        $blog = Blog::where('user_id', Auth::id())->findOrFail($id);
        // SELECT * FROM blogs WHERE user_id = ? AND id = ?;
        return view('blogs.show', compact('blog'));
    }

    public function edit($id)
    {
        $blog = Blog::where('user_id', Auth::id())->findOrFail($id);
        return view('blogs.edit', compact('blog'));
    }

    public function update(BlogRequest $request, $id)
    {
        $blog = Blog::where('user_id', Auth::id())->findOrFail($id);

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('uploads/blogs'), $imageName);
            $blog->image = $imageName;
        }

        $blog->update([
            'title' => $request->title,
            'description' => $request->description,
        ]);
        //UPDATE blogs SET ... WHERE id = ?;
        return redirect()->route('blogs.index')->with('success', 'Blog updated successfully.');
    }

    public function destroy($id)
    {
        $blog = Blog::where('user_id', Auth::id())->findOrFail($id);

        $blog->delete();
        //UPDATE blogs SET deleted_at = ? WHERE id = ?;

        session(['blog_count' => Blog::where('user_id', Auth::id())->count()]);

        return redirect()->route('blogs.index')->with('success', 'Blog moved to trash.');
    }

    public function trashed()
    {
        $blogs = Blog::onlyTrashed()
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('blogs.trashed', compact('blogs'));
    }

    public function restore($id)
{
    $blog = Blog::onlyTrashed()
        ->where('user_id', Auth::id())
        ->findOrFail($id);
    //SELECT * FROM blogs WHERE deleted_at IS NOT NULL AND user_id = ? AND id = ?;

    $blog->restore();
    //UPDATE blogs SET deleted_at = NULL WHERE id = ?;
    session(['blog_count' => Blog::where('user_id', Auth::id())->count()]);

    return redirect()->route('blogs.trashed')->with('success', 'Blog restored successfully.');
}
}
