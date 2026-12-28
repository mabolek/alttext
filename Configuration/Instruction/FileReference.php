<?php

use Mabolek\Highlevel\Instruction\Callback\ConfigurationValueCallback;
use Mabolek\Highlevel\Instruction\Callback\Base64EncodeCallback;
use Mabolek\Highlevel\Instruction\Callback\FileIdToFileContentCallback;
use Mabolek\Highlevel\Instruction\Callback\FileReferenceIdToFileIdCallback;
use Mabolek\Highlevel\Instruction\Callback\RestRequestCallback;
use Mabolek\Highlevel\Instruction\Configuration\FieldButton;

return new FieldButton(
    target: 'sys_file_reference.uid:alternative',
    label: 'Generate Text Alternative',
    icon: 'EXT:alttext/Resources/Public/Icons/AltText.svg',
    callback: [
        FileReferenceIdToFileIdCallback::class,
        FileIdToFileContentCallback::class,
        Base64EncodeCallback::class,
        new RestRequestCallback(
            url: 'https://alttext.ai/api/v1/images',
            requestStructure: 'image.raw',
            responseValuePath: 'alt_text',
            httpMethod: 'POST',
            headers: [
                'X-API-Key' => new ConfigurationValueCallback('apiKey'),
            ],
        )
    ],
);
