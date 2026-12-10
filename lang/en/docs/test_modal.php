<?php

return [
    'filepond_pill' => 'View FilePond Payload',
    'controller_pill' => 'View Controller Payload',
    'filepond_success_title' => 'Files & Form Successfully Posted',
    'filepond_success_desc' => 'Form data was successfully received by `FilepondController::requestTest()` via `$request->all()` without reloading the page.',
    'form_success_title' => 'Form Successfully Posted (Controller Test)',
    'form_success_desc' => 'Form data was successfully received by `FormController::store()` via `$request->all()` without reloading the page.',
    'empty_title' => 'No form data submitted yet.',
    'filepond_empty_desc' => 'Upload files in any documentation test form and click submit to view `$request->all()` live in real-time.',
    'form_empty_desc' => 'Fill in the test form on this documentation page and click submit to view `$request->all()` live in real-time.',
    'tabs' => [
        'summary' => 'File Summary',
        'json' => 'JSON Payload',
        'table' => 'Key-Value Table',
    ],
    'copy_json' => 'Copy JSON',
    'copied' => 'Copied!',
    'copy' => 'Copy',
    'filepond_flow_success_title' => 'FilePond Client-to-Controller Flow Succeeded',
    'filepond_flow_success_desc' => 'FilePond injected the cloud storage key (S3 / Object Key) or server ID into hidden form inputs. Upon submission, the controller receives this key directly in `$request->all()` for database persistence.',
    'table_columns' => [
        'field' => 'Field (Key)',
        'value' => 'Value',
        'type' => 'Data Type',
    ],
    'csrf_valid' => '(Valid CSRF Token)',
    'null_empty' => 'null / empty',
    'response_time' => 'Response time:',
    'close_modal' => 'Close Modal',
];
