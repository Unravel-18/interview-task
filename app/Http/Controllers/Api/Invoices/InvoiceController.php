<?php

namespace App\Http\Controllers\Api\Invoices;

use App\DTO\Api\Invoices\InvoiceCreateDTO;
use App\DTO\Notification\NotifyData;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Invoices\InvoiceCreateRequest;
use App\Http\Requests\Api\Invoices\InvoiceSendRequest;
use App\Http\Resources\Api\Invoices\InvoiceResource;
use App\Http\Responses\Api\BaseResponse;
use App\Services\Invoices\InvoiceService;
use Ramsey\Uuid\Uuid;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class InvoiceController extends Controller
{
    private InvoiceService $service;

    public function __construct(InvoiceService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        $invoices = $this->service->index();
        return BaseResponse::gridData(InvoiceResource::collection($invoices));
    }

    public function show(string $id)
    {
        return BaseResponse::successData(InvoiceResource::make($this->service->show(Uuid::fromString($id))));
    }

    public function store(InvoiceCreateRequest $request)
    {
        $dto = InvoiceCreateDTO::from($request->validated());
        $invoice = $this->service->store($dto);
        return BaseResponse::successData(InvoiceResource::make($invoice));
    }

    public function send(InvoiceSendRequest $request)
    {
        $dto = NotifyData::from($request->validated());
        $result = $this->service->send($dto);
        return BaseResponse::successData(
            status: $result ? ResponseAlias::HTTP_OK : ResponseAlias::HTTP_INTERNAL_SERVER_ERROR,
            message: $result ? null : 'Error sending notification'
        );
    }

}
