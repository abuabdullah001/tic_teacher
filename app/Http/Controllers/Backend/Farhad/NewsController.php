<?php

namespace App\Http\Controllers\Backend\Farhad;

use Illuminate\Http\Request;
use App\Models\News;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Schema;
use Yajra\DataTables\Facades\DataTables;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $data = News::latest()->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('title_en', function ($row) {
                    if (Schema::hasColumn('news', 'title_en')) {
                        return $row->title_en ?: '';
                    }
                    return $row->title ?: '';
                })
                ->addColumn('title_it', function ($row) {
                    if (Schema::hasColumn('news', 'title_it')) {
                        return $row->title_it ?: '';
                    }
                    return '';
                })
                ->addColumn('description_en', function ($row) {
                    $desc = '';
                    if (Schema::hasColumn('news', 'description_en')) {
                        $desc = strip_tags($row->description_en) ?: '';
                    } else {
                        $desc = strip_tags($row->description) ?: '';
                    }
                    return substr($desc, 0, 100) . (strlen($desc) > 100 ? '...' : '');
                })
                ->addColumn('description_it', function ($row) {
                    $desc = '';
                    if (Schema::hasColumn('news', 'description_it')) {
                        $desc = strip_tags($row->description_it) ?: '';
                    }
                    return substr($desc, 0, 100) . (strlen($desc) > 100 ? '...' : '');
                })
                ->addColumn('image', function ($row) {
                    if ($row->image) {
                        $alt = $row->title_en ?: $row->title_it ?: '';
                        return '<img src="' . asset($row->image) . '" alt="' . $alt . '" width="60" height="60">';
                    }
                    return '<span class="text-muted">No Image</span>';
                })
                ->addColumn('publish_date', function ($row) {
                    return $row->publish_date ? date('Y-m-d', strtotime($row->publish_date)) : '';
                })
                ->addColumn('status', function ($row) {
                    $checked = $row->status ? 'checked' : '';
                    return '<div class="form-check form-switch">
                    <input class="form-check-input news-status-switch"
                        type="checkbox"
                        data-id="' . $row->id . '"
                        ' . $checked . '>
                    </div>';
                })

                ->addColumn('action', function ($row) {
                    $action = '';
                    $action .= '<a href="' . route('admin.news.edit', $row->id) . '" class="btn btn-sm btn-primary me-1">
                                       <i class="fa-regular fa-pen-to-square"></i>
                                    </a>';
                    $action .= '<form action="' . route('admin.news.destroy', $row->id) . '" method="POST" style="display:inline-block;">
                                        ' . csrf_field() . method_field('DELETE') . '
                                        <button type="submit" class="btn btn-sm btn-danger delete-button">
                                            <i class="fa-regular fa-trash-can"></i>
                                        </button>
                                    </form>';
                    return $action;
                })
                ->rawColumns(['image', 'status', 'action'])
                ->make(true);
        }
        return view('backend.layouts.news.index');
    }

    public function store(Request $request)
    {

        // dd($request->all());
        $request->validate([
            'title_en' => 'required',
            'title_it' => 'required',
            'description_en' => 'required',
            'description_it' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $news = new News();
        $news->title_en = $request->title_en;
        $news->title_it = $request->title_it;
        $news->description_en = $request->description_en;
        $news->description_it = $request->description_it;
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $filename);
            $news->image = 'uploads/' . $filename;
        }
        $news->publish_date = $request->publish_date;
        $news->status = $request->status;
        $news->save();

        return redirect()->route('admin.news.index')->with('success', 'News created successfully.');
    }

    public function create()
    {
        return view('backend.layouts.news.create');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('backend.layouts.news.edit', compact('news'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'title_en' => 'required',
            'title_it' => 'required',
            'description_en' => 'required',
            'description_it' => 'required',
            'image' => 'image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);
        $news = News::findOrFail($id);
        $news->title_en = $request->title_en;
        $news->title_it = $request->title_it;
        $news->description_en = $request->description_en;
        $news->description_it = $request->description_it;
        $news->slug = Str::slug($request->title_en);
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $filename = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('uploads'), $filename);
            $news->image = 'uploads/' . $filename;
        }
        $news->publish_date = $request->publish_date;
        $news->status = $request->status;
        $news->save();
        return redirect()->route('admin.news.index')->with('success', 'News updated successfully.');
    }

    public function destroy($id)
    {
        $news = News::findOrFail($id);
        $news->delete();
        return redirect()->route('admin.news.index')->with('success', 'News deleted successfully.');
    }

    public function updateStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|integer|exists:news,id',
            'status' => 'required|in:0,1,true,false,1,0'
        ]);

        $news = News::findOrFail($request->id);
        $news->status = filter_var($request->status, FILTER_VALIDATE_BOOLEAN) ? 1 : 0;
        $news->save();

        return response()->json([
            'success' => true,
            'message' => 'Status updated successfully'
        ]);
    }


}
