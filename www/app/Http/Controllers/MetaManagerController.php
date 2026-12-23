<?php

namespace App\Http\Controllers;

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
}
