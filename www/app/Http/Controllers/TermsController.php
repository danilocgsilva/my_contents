<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Infrastructure\Repositories\MetaDataRepository;
use Infrastructure\Repositories\IconRepository;

class TermsController extends Controller
{
    public function __construct(
        private MetaDataRepository $metaDataRepository,
        private IconRepository $iconRepository
    ) {}

    public function index()
    {
        return Inertia::render('Terms/Index', [
            'terms' => $this->metaDataRepository->allMetaTerms(),
            'icons' => $this->iconRepository->all(),
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'value'   => 'required|string',
            'icon_id' => 'required|exists:icons,id',
        ]);
        $this->metaDataRepository->upsertMetaTerm(
            $request->input('value'),
            $request->input('icon_id')
        );
        return redirect()->route('terms.index');
    }

    public function destroy(int $id)
    {
        $this->metaDataRepository->deleteMetaTerm($id);
        return redirect()->route('terms.index');
    }
}
