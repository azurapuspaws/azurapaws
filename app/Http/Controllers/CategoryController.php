<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Task;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // List all categories
    public function index()
    {
        return Category::all();
    }

    // Store new category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|min:2',
        ]);

        Category::create([
            'name' => $request->name,
        ]);

        return redirect()->back()->with('success', 'Category created!');
    }

    public function detail($id)
{
    $category = Category::findOrFail($id);
    $tasks = $category->tasks()
    ->select('id','title','priority')
    ->orderBy('priority','asc')
    ->get();

    return response()->json([
        'category' => $category,
        'tasks' => $tasks
    ]);
}



    // Update category
    public function update(Request $request, $id)
    {
        $cat = Category::findOrFail($id);

        $cat->update([
            'name' => $request->name
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Category updated',
            'category' => $cat
        ]);
    }

    // Delete category
    public function destroy($id)
    {
        Category::destroy($id);

        // Remove category reference from tasks
        Task::where('category_id', $id)->update(['category_id' => null]);

        return redirect()->back()->with('success', 'Category deleted!');
    }

    public function edit($id)
{
    return response()->json(Category::findOrFail($id));
}

public function panel($id)
{
    $category = Category::findOrFail($id);
    $tasks = Task::where('category_id', $id)->get();

    return response()->json([
        'category' => $category,
        'tasks' => $tasks
    ]);
}


}
