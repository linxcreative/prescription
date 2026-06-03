<?php

namespace App\Http\Controllers\Admin\Prescription;

use App\Http\Controllers\Controller;
use App\Services\MasterService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

abstract class MasterController extends Controller
{
    protected string $viewPrefix;
    protected string $routePrefix;
    protected string $title;

    public function __construct(
        protected MasterService $service
    ) {}

    public function index(): View
    {
        $records = $this->service->paginate();
        return view("admin.prescription.{$this->viewPrefix}.index", compact('records'));
    }

    public function create(): View
    {
        return view("admin.prescription.{$this->viewPrefix}.create");
    }

    public function show(int $id): View
    {
        $record = $this->service->find($id);
        return view("admin.prescription.{$this->viewPrefix}.show", compact('record'));
    }

    public function edit(int $id): View
    {
        $record = $this->service->find($id);
        return view("admin.prescription.{$this->viewPrefix}.edit", compact('record'));
    }

    public function destroy(int $id): RedirectResponse
    {
        try {
            $this->service->delete($id);
            return redirect()->route("admin.prescription.{$this->routePrefix}.index")
                ->with('success', "{$this->title} deleted successfully.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', "Failed to delete {$this->title}: " . $e->getMessage());
        }
    }

    public function toggleStatus(int $id): RedirectResponse
    {
        try {
            $status = $this->service->toggleStatus($id);
            $msg = $status ? 'activated' : 'deactivated';
            return redirect()->back()->with('success', "{$this->title} {$msg} successfully.");
        } catch (\Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    protected function performStore(Request $request): mixed
    {
        try {
            $this->service->create($request->validated());
            return redirect()->route("admin.prescription.{$this->routePrefix}.index")
                ->with('success', "{$this->title} created successfully.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', "Failed to create {$this->title}: " . $e->getMessage())
                ->withInput();
        }
    }

    protected function performUpdate(Request $request, int $id): mixed
    {
        try {
            $this->service->update($id, $request->validated());
            return redirect()->route("admin.prescription.{$this->routePrefix}.index")
                ->with('success', "{$this->title} updated successfully.");
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', "Failed to update {$this->title}: " . $e->getMessage())
                ->withInput();
        }
    }
}
