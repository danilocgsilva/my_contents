<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Infrastructure\Repositories\MetaDataRepository;

class MetaManagerController extends Controller
{
    public function __construct(private MetaDataRepository $metaDataRepository) {}

    public function index()
    {
        return Inertia::render('MetaManager/Index', [
            'metas' => $this->metaDataRepository->metaSummary(),
        ]);
    }

    public function toggleRelation(Request $request)
    {
        $request->validate(['meta_name' => 'required|string']);
        $this->metaDataRepository->toggleRelation($request->input('meta_name'));
        return redirect()->route('meta-manager.index');
    }

    public function toggleProminent(Request $request)
    {
        $request->validate(['meta_name' => 'required|string']);
        $this->metaDataRepository->toggleProminent($request->input('meta_name'));
        return redirect()->route('meta-manager.index');
    }

    public function toggleRenderIcon(Request $request)
    {
        $request->validate(['meta_name' => 'required|string']);
        $this->metaDataRepository->toggleRenderIcon($request->input('meta_name'));
        return redirect()->route('meta-manager.index');
    }
}
