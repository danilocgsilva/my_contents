<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Domain\MetaData;
use Infrastructure\Repositories\MetaDataRepository;

class ContentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        $messages = [];
        foreach ($this->input('metadatas', []) as $index => $meta) {
            $messages["metadatas.{$index}.value.exists"]  = 'The content ID must exist in the database!';
            $messages["metadatas.{$index}.value.integer"] = 'The content ID must exist in the database!';
        }
        return $messages;
    }

    public function rules(): array
    {
        $relationMetaNames = app(MetaDataRepository::class)->relationMetaNames();

        $rules = [
            'metadatas'          => 'required|array|min:1',
            'metadatas.*.name'   => 'required|string',
            'metadatas.*.value'  => ['required'],
            'metadatas.*.longText' => 'boolean',
        ];

        foreach ($this->input('metadatas', []) as $index => $meta) {
        if (in_array($meta['name'] ?? '', $relationMetaNames)) {
                $rules["metadatas.{$index}.value"] = ['required', 'integer', 'exists:contents,id'];
            }
        }

        return $rules;
    }

    /**
     * Summary of getMetaDatas
     * @return MetaData[]
     */
    public function getMetaDatas(): array
    {
        $metadatas = [];
        foreach ($this->metadatas as $requestMetadata) {
            $value = null;
            if (filter_var($requestMetadata['value'], FILTER_VALIDATE_INT)) {
                $value = (int) $requestMetadata['value'];
            } else {
                $value = $requestMetadata['value'];
            }
            $metadatas[] = new MetaData($requestMetadata['name'], $value, null, !empty($requestMetadata['longText']));
        }

        return $metadatas;
    }
}
