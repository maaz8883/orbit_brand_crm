<?php

function brief_resolve_sale_id(): ?int
{
    $saleId = $_POST['sale_id'] ?? $_GET['sale_id'] ?? null;

    if ($saleId === null || $saleId === '' || ! ctype_digit((string) $saleId)) {
        return null;
    }

    return (int) $saleId;
}

function brief_resolve_form_id(): ?int
{
    $formId = $_POST['form_id'] ?? $_GET['form_id'] ?? null;

    if ($formId === null || $formId === '' || ! ctype_digit((string) $formId)) {
        return null;
    }

    $formId = (int) $formId;

    return $formId > 0 ? $formId : null;
}

/** @return array<string, array<string, string>> */
function brief_field_labels(): array
{
    return [
        'website' => [
            'client_name'         => "Client's Name",
            'project_name'        => 'Project Name',
            'site_type'           => 'New site or revamp',
            'site_type_other'     => 'Revamp / other details',
            'website_style'       => 'Website style',
            'main_content'        => 'Main content pages',
            'main_content_notes'  => 'Additional content notes',
            'color_preferences'   => 'Color preferences',
            'key_features'        => 'Key features / functionalities',
            'writing_style'       => 'Writing style',
            'target_audience'     => 'Target audience',
            'current_channels'    => 'Current sales / social channels',
            'reference_themes'    => 'Reference website themes / URLs',
            'liked_elements'      => 'Elements liked on other sites',
            'logo_status'         => 'Logo status',
            'has_domain'          => 'Domain name',
            'has_hosting'         => 'Hosting and email',
            'has_images'          => 'Images for website',
            'has_content'         => 'Website content',
        ],
        'logo' => [
            'name'               => 'Name',
            'email'              => 'Email',
            'logo_name'          => 'Logo name',
            'company_slogan'     => 'Company slogan',
            'description'        => 'Competitors reference',
            'bussiness_about'    => 'Business description',
            'additional_detail'  => 'Additional logo details',
            'primarycolor'       => 'Primary color',
            'secondarycolor'     => 'Secondary color',
            'person_name'        => 'Contact person name',
            'person_email'       => 'Contact person email',
            'designation'        => 'Designation',
            'person_phone'       => 'Contact phone',
            'company_address'    => 'Company address',
            'company_phone'      => 'Company phone',
        ],
        'ebook' => [
            'name'                => 'Name',
            'email'               => 'Email',
            'book_title'          => 'Book title',
            'book_subtitle'       => 'Book subtitle',
            'genre'               => 'Genre',
            'word_count'          => 'Word count',
            'synopsis'            => 'Synopsis',
            'target_audience'     => 'Target audience',
            'manuscript_status'   => 'Manuscript status',
            'formats_required'    => 'Formats required',
            'cover_requirements'  => 'Cover requirements',
            'isbn_required'       => 'ISBN required',
            'timeline'            => 'Timeline',
            'reference_books'       => 'Reference books',
            'additional_notes'    => 'Additional notes',
        ],
    ];
}

/** @return list<string> */
function brief_text_fields(string $briefType): array
{
    $fields = [
        'website' => [
            'client_name', 'project_name', 'site_type', 'site_type_other', 'website_style',
            'main_content', 'main_content_notes', 'color_preferences', 'key_features',
            'writing_style', 'target_audience', 'current_channels', 'reference_themes',
            'liked_elements', 'logo_status', 'has_domain', 'has_hosting', 'has_images', 'has_content',
        ],
        'logo' => [
            'name', 'email', 'logo_name', 'company_slogan', 'description', 'bussiness_about',
            'additional_detail', 'primarycolor', 'secondarycolor', 'person_name', 'person_email',
            'designation', 'person_phone', 'company_address', 'company_phone',
        ],
        'ebook' => [
            'name', 'email', 'book_title', 'book_subtitle', 'genre', 'word_count', 'synopsis',
            'target_audience', 'manuscript_status', 'formats_required', 'cover_requirements',
            'isbn_required', 'timeline', 'reference_books', 'additional_notes',
        ],
    ];

    return $fields[$briefType] ?? [];
}

/** @return list<string> */
function brief_required_fields(string $briefType): array
{
    $required = [
        'website' => ['client_name', 'project_name', 'site_type', 'website_style', 'main_content', 'color_preferences', 'key_features', 'writing_style', 'target_audience'],
        'logo'    => ['name', 'email', 'logo_name', 'description', 'bussiness_about', 'additional_detail'],
        'ebook'   => ['name', 'email', 'book_title', 'genre', 'synopsis', 'target_audience', 'manuscript_status', 'formats_required'],
    ];

    return $required[$briefType] ?? [];
}

/** @return array<string, list<string>> */
function brief_file_fields(string $briefType): array
{
    $map = [
        'website' => [
            'color_palette_file'   => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'],
            'reference_files'      => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf'],
            'content_files'        => ['pdf', 'doc', 'docx'],
        ],
        'logo' => [
            'logo_file' => ['jpg', 'jpeg', 'png', 'gif', 'webp', 'pdf', 'ai', 'svg'],
        ],
        'ebook' => [
            'manuscript_file' => ['pdf', 'doc', 'docx'],
        ],
    ];

    return $map[$briefType] ?? [];
}
