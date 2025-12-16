<?php

return [
	'mode'                  => 'utf-8',
	'format'                => 'A4',
	'author' 				=> config('app.pdf_author'),
	'subject'               => '',
	'keywords'              => '',
	'creator'               => config('app.pdf_author'),
	'display_mode'          => 'fullpage',
	'tempDir'               => storage_path('logs/mpdf')
];
