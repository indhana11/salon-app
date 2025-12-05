<?php
namespace App\Http\Controllers;
use Illuminate\Routing\Controller;


use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->only(['create', 'store', 'edit', 'update', 'destroy']);
        $this->middleware('admin')->only(['create', 'store', 'edit', 'update', 'destroy']);
    }

    public function index()
    {
        $categories = ['Hair', 'Face', 'Nails', 'Eyebrow/Lashes', 'Massage/Spa'];
        $selected_category = request('category');
        
        $query = Service::orderBy('name');
        
        if ($selected_category && in_array($selected_category, $categories)) {
            $query->where('category', $selected_category);
        }
        
        $services = $query->get();
        return view('services.index', compact('services', 'categories', 'selected_category'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'=>'required',
            'category'=>'required|in:Hair,Face,Nails,Eyebrow/Lashes,Massage/Spa',
            'price'=>'required|numeric',
            'duration_minutes'=>'nullable|integer'
        ]);

        Service::create($request->only('name','category','description','price','duration_minutes'));
        return redirect()->route('services.index')->with('success','Service created.');
    }

    public function show(Service $service)
    {
        return view('services.show', compact('service'));
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $request->validate([
            'name'=>'required',
            'category'=>'required|in:Hair,Face,Nails,Eyebrow/Lashes,Massage/Spa',
            'price'=>'required|numeric',
            'duration_minutes'=>'nullable|integer'
        ]);

        $service->update($request->only('name','category','description','price','duration_minutes'));
        return redirect()->route('services.index')->with('success','Service updated.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return back()->with('success','Service deleted.');
    }
}
