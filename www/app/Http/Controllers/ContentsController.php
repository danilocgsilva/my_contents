<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use DB;
use Domain\Interfaces\ContentInterface;
use App\Http\Requests\ContentRequest;
use App\Models\Content;
use Domain\Interfaces\ContentRepositoryInterface;
use App\Views\Pagination;
use Infrastructure\Repositories\MetaDataRepository;

class ContentsController extends Controller
{
    public function index(ContentRepositoryInterface $contentRepository, MetaDataRepository $metaDataRepository, Request $request)
    {
        if ($request->has('page')) {
            session(['pagination_number' => $request->query('page')]);
        }
        $paginationNumber = $request->query('page') ?? session('pagination_number', 1);

        $viewPagination = new Pagination(
            $contentRepository
                ->rememberIds()
                ->paginateWithLengthAware($paginationNumber, 10)
        );

        $prominentMetaNames = $metaDataRepository->prominentMetaNames();
        $iconRenderMetaNames = $metaDataRepository->iconRenderMetaNames();
        $metaTermsMap = $metaDataRepository->metaTermsMap();
        $relationMetaNames = $metaDataRepository->relationMetaNames();

        return Inertia::render('Contents/Index', [
            'contents' => $viewPagination->items,
            'nextPageUrl' => $viewPagination->nextPageUrl,
            'previousPageUrl' => $viewPagination->previousPageUrl,
            'currentPage' => $viewPagination->currentPage,
            'lastPage' => $viewPagination->lastPage,
            'previousPageNumber' => $viewPagination->previousPageNumber,
            'nextPageNumber' => $viewPagination->nextPageNumber,
            'prominentMetaNames' => $prominentMetaNames,
            'iconRenderMetaNames' => $iconRenderMetaNames,
            'metaTermsMap' => $metaTermsMap,
            'relationMetaNames' => $relationMetaNames,
        ]);
    }

    public function search(ContentRepositoryInterface $contentRepository, MetaDataRepository $metaDataRepository, Request $request)
    {
        $term = $request->query('q', '');
        $page = $request->query('page', 1);

        $viewPagination = new Pagination(
            $contentRepository->searchPaginate($term, $page, 10)
        );

        $baseUrl = route('contents.search') . '?q=' . urlencode($term);
        $prominentMetaNames = $metaDataRepository->prominentMetaNames();
        $iconRenderMetaNames = $metaDataRepository->iconRenderMetaNames();
        $metaTermsMap = $metaDataRepository->metaTermsMap();
        $relationMetaNames = $metaDataRepository->relationMetaNames();

        return Inertia::render('Contents/Index', [
            'contents' => $viewPagination->items,
            'nextPageUrl' => $viewPagination->nextPageUrl ? $baseUrl . '&page=' . ($page + 1) : null,
            'previousPageUrl' => $viewPagination->previousPageUrl ? $baseUrl . '&page=' . ($page - 1) : null,
            'currentPage' => $viewPagination->currentPage,
            'lastPage' => $viewPagination->lastPage,
            'previousPageNumber' => $viewPagination->previousPageNumber,
            'nextPageNumber' => $viewPagination->nextPageNumber,
            'searchTerm' => $term,
            'prominentMetaNames' => $prominentMetaNames,
            'iconRenderMetaNames' => $iconRenderMetaNames,
            'metaTermsMap' => $metaTermsMap,
            'relationMetaNames' => $relationMetaNames,
        ]);
    }

    public function create(MetaDataRepository $metaDataRepository)
    {
        return Inertia::render('Contents/Create', [
            'relationMetaNames' => $metaDataRepository->relationMetaNames(),
        ]);
    }

    public function store(ContentRequest $request)
    {
        $content = app(ContentInterface::class);

        DB::transaction(function () use ($request, $content) {
            foreach ($request->getMetaDatas() as $metaData) {
                $content->addMeta($metaData);
            }
            $content->persist();
        });

        return redirect()->route('contents.index');
    }

    public function show(Content $content, MetaDataRepository $metaDataRepository)
    {
        $content->load('metadata');
        $domainContent = $content->toDomainWithIds();
        return Inertia::render('Contents/Show', [
            'content'            => $domainContent,
            'csrfToken'          => csrf_token(),
            'relationMetaNames'  => $metaDataRepository->relationMetaNames(),
            'prominentMetaNames' => $metaDataRepository->prominentMetaNames(),
            'iconRenderMetaNames'=> $metaDataRepository->iconRenderMetaNames(),
            'metaTermsMap'       => $metaDataRepository->metaTermsMap(),
            'indexPage'          => session('pagination_number', 1),
        ]);
    }

    public function edit(Content $content, MetaDataRepository $metaDataRepository)
    {
        $content->load('metadata');
        $content = $content->toDomainWithIds();
        return Inertia::render('Contents/Edit', [
            'content'           => $content,
            'csrfToken'         => csrf_token(),
            'relationMetaNames' => $metaDataRepository->relationMetaNames(),
            'indexPage'         => session('pagination_number', 1),
        ]);
    }

    public function update(ContentRequest $request, Content $content, ContentRepositoryInterface $contentRepository)
    {
        $domainContent = app(ContentInterface::class);
        $domainContent->setId($content->id);

        foreach ($request->getMetaDatas() as $metaData) {
            $domainContent->addMeta($metaData);
        }

        DB::transaction(function () use ($contentRepository, $domainContent) {
            $contentRepository->update($domainContent);
        });

        return redirect()->route('contents.show', ['content' => $content->id])->with('success', 'Content updated successfully');
    }

    public function destroy(string $id, ContentRepositoryInterface $contentRepositoryInterface)
    {
        $contentRepositoryInterface->delete($id);
        $paginationNumber = session('pagination_number', 1);
        return redirect()->route('contents.index', ['page' => $paginationNumber]);
    }
}
