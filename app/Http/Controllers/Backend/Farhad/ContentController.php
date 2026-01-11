<?php

namespace App\Http\Controllers\Backend\Farhad;

use Illuminate\Http\Request;
use App\Models\Content;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Yajra\DataTables\Facades\DataTables;

class ContentController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $content = Content::latest()->get();

            return DataTables::of($content)
                ->addIndexColumn()
                ->addColumn('title_en', function ($row) {
                    if (Schema::hasColumn('contents', 'title_en')) {
                        return $row->title_en ?: '';
                    }
                    return $row->title ?? '';
                })
                ->addColumn('title_it', function ($row) {
                    if (Schema::hasColumn('contents', 'title_it')) {
                        return $row->title_it ?: '';
                    }
                    return '';
                })
                ->addColumn('description_en', function ($row) {
                    if (Schema::hasColumn('contents', 'description_en')) {
                        return strip_tags($row->description_en ?: '');
                    }
                    return strip_tags($row->description ?? '');
                })
                ->addColumn('description_it', function ($row) {
                    if (Schema::hasColumn('contents', 'description_it')) {
                        return strip_tags($row->description_it ?: '');
                    }
                    return '';
                })
                // legacy combined columns for backward compatibility
                ->addColumn('title', function ($row) {
                    return Schema::hasColumn('contents', 'title_en') ? ($row->title_en ?: $row->title_it ?: ($row->title ?? '')) : ($row->title ?? '');
                })
                ->addColumn('description', function ($row) {
                    return Schema::hasColumn('contents', 'description_en') ? strip_tags($row->description_en ?: $row->description_it ?: ($row->description ?? '')) : strip_tags($row->description ?? '');
                })
                ->addColumn('image', function ($row) {
                    if ($row->image) {
                        $alt = $row->title_en ?: $row->title_it ?: '';
                        return '<img src="' . asset($row->image) . '" alt="' . $alt . '" width="60" height="60">';
                    }
                    return '<span class="text-muted">No Image</span>';
                })
                ->addColumn('status', function ($row) {
                    $checked = $row->status ? 'checked' : '';
                    return '<div class="form-check form-switch form-switch-right form-switch-md">
                            <input class="form-check-input status-switch" type="checkbox" data-id="' . $row->id . '" data-type="content" ' . $checked . '>
                        </div>';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="btn-group"> 
                            <a href="' . route('admin.content.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                                <i class="fa-regular fa-pen-to-square"></i>
                            </a>
                            <form action="' . route('admin.content.destroy', $row->id) . '" method="POST" style="display:inline-block;" onsubmit="return confirm(\'Are you sure you want to delete this item?\');">
                                ' . csrf_field() . method_field('DELETE') . '
                                <button type="submit" class="btn btn-sm btn-danger delete-button">
                                    <i class="fa-regular fa-trash-can"></i>
                                </button>
                            </form> 
                        </div>';
                })
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }

        return view('backend.layouts.content.index');
        
    }

    public function create()
    {
        return view('backend.layouts.content.create');
    }

    public function store(Request $request){
        // Support both multilingual schema and legacy single-column schema
        if (Schema::hasColumn('contents', 'title_en')) {
            $request->validate([
                'title_en' => 'required|string|max:255',
                'title_it' => 'nullable|string|max:255',
                'description_en' => 'required',
                'description_it' => 'nullable',
            ]);

            $content = new Content();
            $content->title_en = $request->input('title_en');
            $content->title_it = $request->input('title_it');
            $content->description_en = $request->input('description_en');
            $content->description_it = $request->input('description_it');
        } else {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required',
            ]);

            $content = new Content();
            $content->title = $request->input('title');
            $content->description = $request->input('description');
        }
        if($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $filename);
            $content->image = 'uploads/' . $filename;
        }

        $content->save();

        return redirect()->route('admin.content.index')->with('success', 'Content created successfully.');
    }

    public function edit($id)
    {
        $content = Content::findOrFail($id);
        return view('backend.layouts.content.edit', compact('content'));
    }

    public function update(Request $request, $id)
    {
        // Support both multilingual and legacy schema on update
        $content = Content::findOrFail($id);
        if (Schema::hasColumn('contents', 'title_en')) {
            $request->validate([
                'title_en' => 'required|string|max:255',
                'title_it' => 'nullable|string|max:255',
                'description_en' => 'required',
                'description_it' => 'nullable',
            ]);

            $content->title_en = $request->input('title_en');
            $content->title_it = $request->input('title_it');
            $content->description_en = $request->input('description_en');
            $content->description_it = $request->input('description_it');
        } else {
            $request->validate([
                'title' => 'required|string|max:255',
                'description' => 'required',
            ]);

            $content->title = $request->input('title');
            $content->description = $request->input('description');
        }

        if($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $filename);
            $content->image = 'uploads/' . $filename;
        }
        $content->save();

        return redirect()->route('admin.content.index')->with('success', 'Content updated successfully.');
    }

    public function destroy($id)
    {
        $content = Content::findOrFail($id);
        $content->delete();
        return redirect()->back()->with('success', 'Content deleted successfully.');
    }
    
}
