<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Auth;
use Yajra\DataTables\Facades\DataTables;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('admin.category.index');
    }
     public function index2()
    {
        return view('manager.category.index');
    }

    /**
     * Server-side DataTables.
     */
    public function data()
    {
        $categories = Category::select(['id', 'category_name', 'created_at']);

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('action', function($category){
                $showUrl = route('admin.categories.show', $category->id);
                $editUrl = route('admin.categories.edit', $category->id);
                $deleteButton = '
                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="'.$category->id.'" title="Delete Category">
                        <i class="fas fa-trash"></i>
                    </button>';

                return '
                    <a href="'.$showUrl.'" class="btn btn-info btn-sm" title="View Category">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="'.$editUrl.'" class="btn btn-warning btn-sm" title="Edit Category">
                        <i class="fas fa-edit"></i>
                    </a>
                    ' . $deleteButton;
            })
            ->rawColumns(['action'])
            ->make(true);
    }

     public function data2()
    {
        $categories = Category::select(['id', 'category_name', 'created_at']);

        return DataTables::of($categories)
            ->addIndexColumn()
            ->addColumn('action', function($category){
                $showUrl = route('manager.categories.show', $category->id);
                $editUrl = route('manager.categories.edit', $category->id);
                $deleteButton = '
                    <button type="button" class="btn btn-danger btn-sm" data-toggle="modal" data-target="#deleteConfirmationModal" data-id="'.$category->id.'" title="Delete Category">
                        <i class="fas fa-trash"></i>
                    </button>';

                return '
                    <a href="'.$showUrl.'" class="btn btn-info btn-sm" title="View Category">
                        <i class="fas fa-eye"></i>
                    </a>
                    <a href="'.$editUrl.'" class="btn btn-warning btn-sm" title="Edit Category">
                        <i class="fas fa-edit"></i>
                    </a>
                    ' . $deleteButton;
            })
            ->rawColumns(['action'])
            ->make(true);
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    public function create2()
    {
        return view('manager.category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name',
        ]);

        $category = Category::create($validatedData);
         ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Category: ' . $category->category_name,
        ]);
        return redirect()->route('admin.categories.index')->with('success', 'Category created successfully.');
    }

     public function store2(Request $request)
    {
        $validatedData = $request->validate([
            'category_name' => 'required|string|max:100|unique:categories,category_name',
        ]);

        $category = Category::create($validatedData);
         ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Category: ' . $category->category_name,
        ]);
        return redirect()->route('manager.categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        return view('admin.category.show', compact('category'));
    }

     public function show2(Category $category)
    {
        return view('manager.category.show', compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        return view('admin.category.edit', compact('category'));
    }

      public function edit2(Category $category)
    {
        return view('manager.category.edit', compact('category'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $validatedData = $request->validate([
            'category_name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category->id)],
        ]);

        $category->update($validatedData);
         ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Category: ' . $category->category_name,
        ]);
        return redirect()->route('admin.categories.index')->with('success', 'Category updated successfully.');
    }

     public function update2(Request $request, Category $category)
    {
        $validatedData = $request->validate([
            'category_name' => ['required', 'string', 'max:100', Rule::unique('categories')->ignore($category->id)],
        ]);

        $category->update($validatedData);
         ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Updated Category: ' . $category->category_name,
        ]);
        return redirect()->route('manager.categories.index')->with('success', 'Category updated successfully.');
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        try {
            $category->delete();
             ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Category: ' . $category->category_name,
        ]);
            return redirect()->route('admin.categories.index')->with('success', 'Category deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('admin.categories.index')->with('error', 'Cannot delete category because it is currently used by products.');
            }
            throw $e;
        }
    }

     public function destroy2(Category $category)
    {
        try {
            $category->delete();
             ActivityLog::create([
            'user_id' => Auth::id(),
            'action' => 'User ' . (Auth::user()->name ?? 'System') . ' Deleted Category: ' . $category->category_name,
        ]);
            return redirect()->route('manager.categories.index')->with('success', 'Category deleted successfully.');
        } catch (\Illuminate\Database\QueryException $e) {
            if ($e->getCode() == "23000") {
                return redirect()->route('manager.categories.index')->with('error', 'Cannot delete category because it is currently used by products.');
            }
            throw $e;
        }
    }
}
