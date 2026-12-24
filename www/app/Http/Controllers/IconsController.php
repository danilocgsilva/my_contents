<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Infrastructure\Repositories\IconRepository;

class IconsController extends Controller
{
    public function __construct(private IconRepository $iconRepository) {}

    public function index()
    {
        return Inertia::render('Icons/Index', [
            'icons' => $this->iconRepository->all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'file' => 'required|file|mimes:jpeg,png,gif,webp,svg|max:2048',
        ]);

        $this->iconRepository->store($request->input('name'), $request->file('file'));

        return redirect()->route('icons.index');
    }

    public function destroy(int $id)
    {
        $this->iconRepository->delete($id);

        return redirect()->route('icons.index');
    }
}
