<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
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
            'metadatas'              => 'required|array|min:1',
            'metadatas.*.name'       => 'required|string',
            'metadatas.*.longText'   => 'boolean',
            'metadatas.*.isFile'     => 'boolean',
            // value is required only when no file is being uploaded
            'metadatas.*.value'      => ['nullable'],
            'metadatas.*.file'       => ['nullable', 'file', 'max:102400'], // 100 MB
        ];

        foreach ($this->input('metadatas', []) as $index => $meta) {
            if (in_array($meta['name'] ?? '', $relationMetaNames)) {
                $rules["metadatas.{$index}.value"] = ['required', 'integer', 'exists:contents,id'];
            }
        }

        return $rules;
    }

    /**
     * @return MetaData[]
     */
    public function getMetaDatas(): array
    {
        $metadatas = [];

        foreach ($this->metadatas as $index => $requestMetadata) {
            $isFile = !empty($requestMetadata['isFile']);

            if ($isFile) {
                $uploadedFile = $this->file("metadatas.{$index}.file");

                if ($uploadedFile && $uploadedFile->isValid()) {
                    $path = $uploadedFile->storeAs(
                        'content-files',
                        Str::uuid() . '.' . $uploadedFile->getClientOriginalExtension(),
                        'public'
                    );

                    $fileAttrs = json_encode([
                        'disk'          => 'public',
                        'path'          => $path,
                        'original_name' => $uploadedFile->getClientOriginalName(),
                        'mime_type'     => $uploadedFile->getMimeType(),
                        'size'          => $uploadedFile->getSize(),
                    ]);

                    $metadatas[] = new MetaData(
                        $requestMetadata['name'],
                        $fileAttrs,
                        null,
                        false,
                        true
                    );
                }
                continue;
            }

            $value = $requestMetadata['value'] ?? '';
            if (filter_var($value, FILTER_VALIDATE_INT)) {
                $value = (int) $value;
            }

            $metadatas[] = new MetaData(
                $requestMetadata['name'],
                $value,
                null,
                !empty($requestMetadata['longText'])
            );
        }

        return $metadatas;
    }
}
