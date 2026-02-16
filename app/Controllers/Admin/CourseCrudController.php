<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\AdminCourseModel;
use App\Models\Admin\CourseAudienceItemModel;
use App\Models\Admin\CourseCapstoneProjectModel;
use App\Models\Admin\CourseCurriculumItemModel;
use App\Models\Admin\CourseHighlightModel;
use App\Models\Admin\CourseMasteryItemModel;
use App\Models\Admin\CourseQuickInfoModel;
use Config\Database;
use Throwable;

class CourseCrudController extends BaseController
{
    private AdminCourseModel $courses;
    private CourseQuickInfoModel $quickInfos;
    private CourseMasteryItemModel $masteryItems;
    private CourseHighlightModel $highlights;
    private CourseCurriculumItemModel $curriculumItems;
    private CourseCapstoneProjectModel $capstoneProjects;
    private CourseAudienceItemModel $audienceItems;

    private string $uploadDir;

    public function __construct()
    {
        $this->courses = new AdminCourseModel();
        $this->quickInfos = new CourseQuickInfoModel();
        $this->masteryItems = new CourseMasteryItemModel();
        $this->highlights = new CourseHighlightModel();
        $this->curriculumItems = new CourseCurriculumItemModel();
        $this->capstoneProjects = new CourseCapstoneProjectModel();
        $this->audienceItems = new CourseAudienceItemModel();

        $this->uploadDir = rtrim(FCPATH, DIRECTORY_SEPARATOR)
            . DIRECTORY_SEPARATOR . 'uploads'
            . DIRECTORY_SEPARATOR . 'courses';
    }

    public function index()
    {
        $search = trim((string) $this->request->getGet('q'));
        $query = $this->courses;

        if ($search !== '') {
            $query
                ->groupStart()
                ->like('title', $search)
                ->orLike('slug', $search)
                ->orLike('tagline', $search)
                ->groupEnd();
        }

        $courses = $query
            ->orderBy('created_at', 'desc')
            ->paginate(10, 'courses');

        return view('admin/course_crud/index', [
            'title' => 'Courses',
            'active' => 'courses',
            'courses' => $courses,
            'pager' => $this->courses->pager,
            'search' => $search,
        ]);
    }

    public function create()
    {
        return view('admin/course_crud/create', [
            'title' => 'Create Course',
            'active' => 'courses',
            'course' => $this->defaultCourse(),
            'sections' => $this->defaultSections(),
        ]);
    }

    public function store()
    {
        if (! $this->validate($this->baseRules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $errors = [];
        $payload = $this->coursePayloadFromRequest();
        $payload['slug'] = $this->resolveSlug($payload['slug'], $payload['title']);

        if ($payload['slug'] === '') {
            $errors['slug'] = 'Slug is required after sanitization. Use letters, numbers, and hyphens.';
        } elseif ($this->courses->slugExists($payload['slug'])) {
            $errors['slug'] = 'This slug is already in use.';
        }

        $errors = array_merge($errors, $this->validateCourseImages(true));

        [$sections, $sectionErrors] = $this->extractSectionPayload();
        $errors = array_merge($errors, $sectionErrors);

        if ($errors !== []) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $errors);
        }

        $db = Database::connect();
        $uploadedPaths = [];

        try {
            $db->transBegin();

            $imagePayload = $this->moveUploadedImages($payload['slug']);
            $uploadedPaths = $imagePayload['uploaded_paths'];
            $payload = array_merge($payload, $imagePayload['payload']);

            $courseId = $this->courses->insert($this->courses->sanitizePayload($payload), true);

            if ($courseId === false) {
                $modelErrors = $this->courses->errors();
                throw new \RuntimeException($modelErrors !== [] ? implode(' ', $modelErrors) : 'Failed to create course.');
            }

            $this->persistSections((int) $courseId, $sections);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed while creating the course.');
            }

            $db->transCommit();
        } catch (Throwable $exception) {
            $db->transRollback();

            $this->cleanupUploadedFiles($uploadedPaths);
            log_message('error', 'Admin course create failed: {message}', ['message' => $exception->getMessage()]);

            return redirect()->back()
                ->withInput()
                ->with('errors', ['form' => 'Unable to create course at this time.']);
        }

        return redirect()->to(site_url('admin/courses'))
            ->with('success', 'Course created successfully.');
    }

    public function edit(int $id)
    {
        $course = $this->courses->find($id);

        if (! $course) {
            return redirect()->to(site_url('admin/courses'))
                ->with('error', 'Course not found.');
        }

        return view('admin/course_crud/edit', [
            'title' => 'Edit Course',
            'active' => 'courses',
            'course' => $course,
            'sections' => $this->loadSections((int) $course['id']),
        ]);
    }

    public function update(int $id)
    {
        $course = $this->courses->find($id);

        if (! $course) {
            return redirect()->to(site_url('admin/courses'))
                ->with('error', 'Course not found.');
        }

        if (! $this->validate($this->baseRules())) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $this->validator->getErrors());
        }

        $errors = [];
        $payload = $this->coursePayloadFromRequest();
        $payload['slug'] = $this->resolveSlug($payload['slug'], $payload['title']);

        if ($payload['slug'] === '') {
            $errors['slug'] = 'Slug is required after sanitization. Use letters, numbers, and hyphens.';
        } elseif ($this->courses->slugExists($payload['slug'], $id)) {
            $errors['slug'] = 'This slug is already in use.';
        }

        $errors = array_merge($errors, $this->validateCourseImages(false));

        [$sections, $sectionErrors] = $this->extractSectionPayload();
        $errors = array_merge($errors, $sectionErrors);

        if ($errors !== []) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $errors);
        }

        $db = Database::connect();
        $uploadedPaths = [];
        $oldFilesToDelete = [];

        try {
            $db->transBegin();

            $imagePayload = $this->moveUploadedImages($payload['slug'], $course);
            $uploadedPaths = $imagePayload['uploaded_paths'];
            $oldFilesToDelete = [
                ...$imagePayload['replaced_old_paths'],
            ];

            $payload = array_merge($payload, $imagePayload['payload']);

            if (! $this->courses->update($id, $this->courses->sanitizePayload($payload))) {
                $modelErrors = $this->courses->errors();
                throw new \RuntimeException($modelErrors !== [] ? implode(' ', $modelErrors) : 'Failed to update course.');
            }

            $this->clearSections($id);
            $this->persistSections($id, $sections);

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed while updating the course.');
            }

            $db->transCommit();
        } catch (Throwable $exception) {
            $db->transRollback();

            $this->cleanupUploadedFiles($uploadedPaths);
            log_message('error', 'Admin course update failed: {message}', ['message' => $exception->getMessage()]);

            return redirect()->back()
                ->withInput()
                ->with('errors', ['form' => 'Unable to update course at this time.']);
        }

        $this->cleanupUploadedFiles($oldFilesToDelete);

        return redirect()->to(site_url('admin/courses'))
            ->with('success', 'Course updated successfully.');
    }

    public function delete(int $id)
    {
        $course = $this->courses->find($id);

        if (! $course) {
            return redirect()->to(site_url('admin/courses'))
                ->with('error', 'Course not found.');
        }

        $db = Database::connect();

        try {
            $db->transBegin();

            $this->clearSections($id);

            if (! $this->courses->delete($id)) {
                throw new \RuntimeException('Unable to delete course.');
            }

            if ($db->transStatus() === false) {
                throw new \RuntimeException('Database transaction failed while deleting the course.');
            }

            $db->transCommit();
        } catch (Throwable $exception) {
            $db->transRollback();

            log_message('error', 'Admin course delete failed: {message}', ['message' => $exception->getMessage()]);

            return redirect()->to(site_url('admin/courses'))
                ->with('error', 'Unable to delete course.');
        }

        $files = [];
        $bannerPath = $this->resolveStoredImageAbsolutePath($course['banner_image'] ?? null);
        if ($bannerPath !== null) {
            $files[] = $bannerPath;
        }
        $thumbnailPath = $this->resolveStoredImageAbsolutePath($course['thumbnail_image'] ?? null);
        if ($thumbnailPath !== null) {
            $files[] = $thumbnailPath;
        }
        $this->cleanupUploadedFiles($files);

        return redirect()->to(site_url('admin/courses'))
            ->with('success', 'Course deleted successfully.');
    }

    private function baseRules(): array
    {
        return [
            'title' => 'required|min_length[3]|max_length[200]',
            'slug' => 'permit_empty|max_length[220]|regex_match[/^[A-Za-z0-9\-]+$/]',
            'tagline' => 'permit_empty|max_length[255]',
            'hero_heading' => 'required|max_length[255]',
            'hero_description' => 'required',
            'duration_text' => 'permit_empty|max_length[120]',
            'schedule_text' => 'permit_empty|max_length[120]',
            'mode_text' => 'permit_empty|max_length[120]',
            'mastery_intro' => 'permit_empty|max_length[255]',
            'highlights_intro' => 'permit_empty|max_length[255]',
            'syllabus_button_label' => 'permit_empty|max_length[120]',
            'syllabus_url' => 'permit_empty|max_length[255]',
            'curriculum_intro' => 'permit_empty|max_length[255]',
            'capstone_intro' => 'permit_empty|max_length[255]',
            'audience_intro' => 'permit_empty|max_length[255]',
            'enroll_heading' => 'permit_empty|max_length[255]',
            'enroll_description' => 'permit_empty',
            'enroll_primary_label' => 'permit_empty|max_length[100]',
            'enroll_primary_url' => 'permit_empty|max_length[255]',
            'enroll_secondary_label' => 'permit_empty|max_length[100]',
            'enroll_secondary_url' => 'permit_empty|max_length[255]',
            'visibility' => 'required|in_list[show,hidden]',
            'seo_meta_title' => 'permit_empty|max_length[255]',
            'seo_meta_description' => 'permit_empty|max_length[320]',
            'seo_meta_keywords' => 'permit_empty|max_length[255]',
            'seo_canonical_url' => 'permit_empty|max_length[255]',
            'seo_og_title' => 'permit_empty|max_length[255]',
            'seo_og_description' => 'permit_empty|max_length[320]',
            'seo_robots_index' => 'required|in_list[0,1]',
            'seo_robots_follow' => 'required|in_list[0,1]',
        ];
    }

    private function coursePayloadFromRequest(): array
    {
        return [
            'title' => trim((string) $this->request->getPost('title')),
            'slug' => trim((string) $this->request->getPost('slug')),
            'tagline' => trim((string) $this->request->getPost('tagline')),
            'hero_heading' => trim((string) $this->request->getPost('hero_heading')),
            'hero_description' => trim((string) $this->request->getPost('hero_description')),
            'duration_text' => trim((string) $this->request->getPost('duration_text')),
            'schedule_text' => trim((string) $this->request->getPost('schedule_text')),
            'mode_text' => trim((string) $this->request->getPost('mode_text')),
            'mastery_intro' => trim((string) $this->request->getPost('mastery_intro')),
            'highlights_intro' => trim((string) $this->request->getPost('highlights_intro')),
            'syllabus_button_label' => trim((string) $this->request->getPost('syllabus_button_label')),
            'syllabus_url' => trim((string) $this->request->getPost('syllabus_url')),
            'curriculum_intro' => trim((string) $this->request->getPost('curriculum_intro')),
            'capstone_intro' => trim((string) $this->request->getPost('capstone_intro')),
            'audience_intro' => trim((string) $this->request->getPost('audience_intro')),
            'enroll_heading' => trim((string) $this->request->getPost('enroll_heading')),
            'enroll_description' => trim((string) $this->request->getPost('enroll_description')),
            'enroll_primary_label' => trim((string) $this->request->getPost('enroll_primary_label')),
            'enroll_primary_url' => trim((string) $this->request->getPost('enroll_primary_url')),
            'enroll_secondary_label' => trim((string) $this->request->getPost('enroll_secondary_label')),
            'enroll_secondary_url' => trim((string) $this->request->getPost('enroll_secondary_url')),
            'visibility' => (string) $this->request->getPost('visibility') === 'show' ? 'show' : 'hidden',
            'seo_meta_title' => trim((string) $this->request->getPost('seo_meta_title')),
            'seo_meta_description' => trim((string) $this->request->getPost('seo_meta_description')),
            'seo_meta_keywords' => trim((string) $this->request->getPost('seo_meta_keywords')),
            'seo_canonical_url' => trim((string) $this->request->getPost('seo_canonical_url')),
            'seo_og_title' => trim((string) $this->request->getPost('seo_og_title')),
            'seo_og_description' => trim((string) $this->request->getPost('seo_og_description')),
            'seo_robots_index' => (int) ((string) $this->request->getPost('seo_robots_index') === '0' ? 0 : 1),
            'seo_robots_follow' => (int) ((string) $this->request->getPost('seo_robots_follow') === '0' ? 0 : 1),
        ];
    }

    private function resolveSlug(string $providedSlug, string $title): string
    {
        $candidate = $providedSlug !== '' ? $providedSlug : $title;
        $slug = strtolower(trim($candidate));
        $slug = preg_replace('/[^a-z0-9\-\s]/', '', $slug) ?? '';
        $slug = preg_replace('/[\s\-]+/', '-', $slug) ?? '';

        return trim($slug, '-');
    }

    private function validateCourseImages(bool $isCreate): array
    {
        $errors = [];

        $allowedMimes = [
            'image/jpeg',
            'image/jpg',
            'image/png',
            'image/webp',
        ];

        foreach (['banner_image' => 'Banner image', 'thumbnail_image' => 'Thumbnail image'] as $field => $label) {
            $file = $this->request->getFile($field);

            if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE) {
                if ($isCreate) {
                    $errors[$field] = $label . ' is required.';
                }

                continue;
            }

            if (! $file->isValid()) {
                $errors[$field] = $label . ' upload failed.';
                continue;
            }

            $mime = strtolower((string) $file->getMimeType());
            $tmpPath = (string) $file->getTempName();
            $isImageFile = $tmpPath !== '' && is_file($tmpPath) && @getimagesize($tmpPath) !== false;

            if (! in_array($mime, $allowedMimes, true) || ! $isImageFile) {
                $errors[$field] = $label . ' must be a valid JPG, PNG, or WebP image.';
                continue;
            }

            if ($file->getSize() > 4 * 1024 * 1024) {
                $errors[$field] = $label . ' must be 4MB or less.';
            }
        }

        return $errors;
    }

    /**
     * @param array<string, mixed>|null $existingCourse
     * @return array{payload: array<string, string>, uploaded_paths: list<string>, replaced_old_paths: list<string>}
     */
    private function moveUploadedImages(string $slug, ?array $existingCourse = null): array
    {
        $payload = [];
        $uploadedPaths = [];
        $oldPaths = [];

        $normalizedSlug = $this->resolveSlug($slug, $slug);
        if ($normalizedSlug === '') {
            $normalizedSlug = 'course-assets';
        }

        $courseImageDir = $this->uploadDir . DIRECTORY_SEPARATOR . $normalizedSlug;

        foreach (['banner_image' => 'banner', 'thumbnail_image' => 'thumbnail'] as $field => $prefix) {
            $file = $this->request->getFile($field);

            if (! $file || $file->getError() === UPLOAD_ERR_NO_FILE || ! $file->isValid()) {
                continue;
            }

            $this->ensureUploadDirectory($this->uploadDir);
            $this->ensureUploadDirectory($courseImageDir);

            $newFileName = $prefix . '-' . $file->getRandomName();
            $file->move($courseImageDir, $newFileName);

            $storedPath = $normalizedSlug . '/' . $newFileName;
            $payload[$field] = $storedPath;
            $uploadedPaths[] = $courseImageDir . DIRECTORY_SEPARATOR . $newFileName;

            $oldFile = trim((string) ($existingCourse[$field] ?? ''));
            if ($oldFile !== '') {
                $oldPath = $this->resolveStoredImageAbsolutePath($oldFile);
                if ($oldPath !== null) {
                    $oldPaths[] = $oldPath;
                }
            }
        }

        return [
            'payload' => $payload,
            'uploaded_paths' => $uploadedPaths,
            'replaced_old_paths' => array_values(array_unique($oldPaths)),
        ];
    }

    private function ensureUploadDirectory(string $directoryPath): void
    {
        if (is_dir($directoryPath)) {
            return;
        }

        if (! mkdir($directoryPath, 0755, true) && ! is_dir($directoryPath)) {
            throw new \RuntimeException('Unable to create upload directory.');
        }
    }

    /**
     * @param list<string> $files
     */
    private function cleanupUploadedFiles(array $files): void
    {
        foreach ($files as $filePath) {
            if (is_file($filePath)) {
                unlink($filePath);
                $this->cleanupEmptyImageDirectories(dirname($filePath));
            }
        }
    }

    private function resolveStoredImageAbsolutePath(?string $storedPath): ?string
    {
        $value = trim((string) $storedPath);
        if ($value === '') {
            return null;
        }

        if (preg_match('#^[a-z]+://#i', $value) === 1) {
            return null;
        }

        $normalized = ltrim(str_replace('\\', '/', $value), '/');
        if ($normalized === '' || str_contains($normalized, '..')) {
            return null;
        }

        return $this->uploadDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $normalized);
    }

    private function cleanupEmptyImageDirectories(string $directory): void
    {
        $baseDir = rtrim($this->uploadDir, DIRECTORY_SEPARATOR);
        $currentDir = rtrim($directory, DIRECTORY_SEPARATOR);

        while ($currentDir !== '' && $currentDir !== $baseDir) {
            if (! str_starts_with($currentDir, $baseDir . DIRECTORY_SEPARATOR)) {
                break;
            }

            if (! is_dir($currentDir)) {
                break;
            }

            $entries = scandir($currentDir);
            if ($entries === false || count($entries) > 2) {
                break;
            }

            rmdir($currentDir);
            $currentDir = rtrim(dirname($currentDir), DIRECTORY_SEPARATOR);
        }
    }

    /**
     * @return array{0: array<string, array<int, array<string, string|int>>>, 1: array<string, string>}
     */
    private function extractSectionPayload(): array
    {
        $errors = [];

        $quickInfos = $this->extractQuickInfos();
        if ($quickInfos === []) {
            $errors['section_quick_info'] = 'Add at least one Quick Info item.';
        }

        $masteryItems = $this->extractTitleDescriptionRows('mastery_title', 'mastery_description', 'Add at least one item for What you will master.');
        if (isset($masteryItems['error'])) {
            $errors['section_mastery'] = (string) $masteryItems['error'];
            $masteryRows = [];
        } else {
            $masteryRows = $masteryItems['rows'];
        }

        $highlightRows = $this->extractSingleTextRows('highlight_text', 'Add at least one Course Highlight.');
        if (isset($highlightRows['error'])) {
            $errors['section_highlights'] = (string) $highlightRows['error'];
            $highlightItems = [];
        } else {
            $highlightItems = $highlightRows['rows'];
        }

        $curriculumRows = $this->extractCurriculumRows();
        if ($curriculumRows === []) {
            $errors['section_curriculum'] = 'Add at least one Program curriculum item.';
        }

        $capstoneItems = $this->extractTitleDescriptionRows('capstone_title', 'capstone_description', 'Add at least one Capstone project.');
        if (isset($capstoneItems['error'])) {
            $errors['section_capstone'] = (string) $capstoneItems['error'];
            $capstoneRows = [];
        } else {
            $capstoneRows = $capstoneItems['rows'];
        }

        $audienceItems = $this->extractTitleDescriptionRows('audience_title', 'audience_description', 'Add at least one Who this is for item.');
        if (isset($audienceItems['error'])) {
            $errors['section_audience'] = (string) $audienceItems['error'];
            $audienceRows = [];
        } else {
            $audienceRows = $audienceItems['rows'];
        }

        return [
            [
                'quick_infos' => $quickInfos,
                'mastery_items' => $masteryRows,
                'highlights' => $highlightItems,
                'curriculum_items' => $curriculumRows,
                'capstone_projects' => $capstoneRows,
                'audience_items' => $audienceRows,
            ],
            $errors,
        ];
    }

    /**
     * @return list<array{icon_class: string, label: string, value: string}>
     */
    private function extractQuickInfos(): array
    {
        $icons = $this->request->getPost('quick_info_icon');
        $labels = $this->request->getPost('quick_info_label');
        $values = $this->request->getPost('quick_info_value');

        $icons = is_array($icons) ? $icons : [];
        $labels = is_array($labels) ? $labels : [];
        $values = is_array($values) ? $values : [];

        $length = max(count($icons), count($labels), count($values));
        $rows = [];

        for ($index = 0; $index < $length; $index++) {
            $icon = trim((string) ($icons[$index] ?? ''));
            $label = trim((string) ($labels[$index] ?? ''));
            $value = trim((string) ($values[$index] ?? ''));

            if ($icon === '' && $label === '' && $value === '') {
                continue;
            }

            if ($label === '' || $value === '') {
                continue;
            }

            $rows[] = [
                'icon_class' => $icon,
                'label' => $label,
                'value' => $value,
            ];
        }

        return $rows;
    }

    /**
     * @return array{rows: list<array{title: string, description: string}>, error?: string}
     */
    private function extractTitleDescriptionRows(
        string $titleField,
        string $descriptionField,
        string $emptyMessage
    ): array {
        $titles = $this->request->getPost($titleField);
        $descriptions = $this->request->getPost($descriptionField);

        $titles = is_array($titles) ? $titles : [];
        $descriptions = is_array($descriptions) ? $descriptions : [];

        $length = max(count($titles), count($descriptions));
        $rows = [];

        for ($index = 0; $index < $length; $index++) {
            $title = trim((string) ($titles[$index] ?? ''));
            $description = trim((string) ($descriptions[$index] ?? ''));

            if ($title === '' && $description === '') {
                continue;
            }

            if ($title === '' || $description === '') {
                return [
                    'rows' => [],
                    'error' => 'Each row in this section requires both title and description.',
                ];
            }

            $rows[] = [
                'title' => $title,
                'description' => $description,
            ];
        }

        if ($rows === []) {
            return [
                'rows' => [],
                'error' => $emptyMessage,
            ];
        }

        return [
            'rows' => $rows,
        ];
    }

    /**
     * @return array{rows: list<array{highlight_text: string}>, error?: string}
     */
    private function extractSingleTextRows(string $field, string $emptyMessage): array
    {
        $texts = $this->request->getPost($field);
        $texts = is_array($texts) ? $texts : [];

        $rows = [];

        foreach ($texts as $text) {
            $value = trim((string) $text);

            if ($value === '') {
                continue;
            }

            $rows[] = [
                'highlight_text' => $value,
            ];
        }

        if ($rows === []) {
            return [
                'rows' => [],
                'error' => $emptyMessage,
            ];
        }

        return [
            'rows' => $rows,
        ];
    }

    /**
     * @return list<array{timeframe: string, title: string, description: string}>
     */
    private function extractCurriculumRows(): array
    {
        $timeframes = $this->request->getPost('curriculum_timeframe');
        $titles = $this->request->getPost('curriculum_title');
        $descriptions = $this->request->getPost('curriculum_description');

        $timeframes = is_array($timeframes) ? $timeframes : [];
        $titles = is_array($titles) ? $titles : [];
        $descriptions = is_array($descriptions) ? $descriptions : [];

        $length = max(count($timeframes), count($titles), count($descriptions));
        $rows = [];

        for ($index = 0; $index < $length; $index++) {
            $timeframe = trim((string) ($timeframes[$index] ?? ''));
            $title = trim((string) ($titles[$index] ?? ''));
            $description = trim((string) ($descriptions[$index] ?? ''));

            if ($timeframe === '' && $title === '' && $description === '') {
                continue;
            }

            if ($title === '' || $description === '') {
                continue;
            }

            $rows[] = [
                'timeframe' => $timeframe,
                'title' => $title,
                'description' => $description,
            ];
        }

        return $rows;
    }

    /**
     * @param array<string, array<int, array<string, string|int>>> $sections
     */
    private function persistSections(int $courseId, array $sections): void
    {
        $timestamp = date('Y-m-d H:i:s');

        $quickInfoRows = [];
        foreach ($sections['quick_infos'] as $index => $row) {
            $quickInfoRows[] = [
                'course_id' => $courseId,
                'icon_class' => (string) $row['icon_class'],
                'label' => (string) $row['label'],
                'value' => (string) $row['value'],
                'sort_order' => $index,
                'created_at' => $timestamp,
            ];
        }

        if ($quickInfoRows !== []) {
            $this->quickInfos->insertBatch($quickInfoRows);
        }

        $masteryRows = [];
        foreach ($sections['mastery_items'] as $index => $row) {
            $masteryRows[] = [
                'course_id' => $courseId,
                'title' => (string) $row['title'],
                'description' => (string) $row['description'],
                'sort_order' => $index,
                'created_at' => $timestamp,
            ];
        }

        if ($masteryRows !== []) {
            $this->masteryItems->insertBatch($masteryRows);
        }

        $highlightRows = [];
        foreach ($sections['highlights'] as $index => $row) {
            $highlightRows[] = [
                'course_id' => $courseId,
                'highlight_text' => (string) $row['highlight_text'],
                'sort_order' => $index,
                'created_at' => $timestamp,
            ];
        }

        if ($highlightRows !== []) {
            $this->highlights->insertBatch($highlightRows);
        }

        $curriculumRows = [];
        foreach ($sections['curriculum_items'] as $index => $row) {
            $curriculumRows[] = [
                'course_id' => $courseId,
                'timeframe' => (string) $row['timeframe'],
                'title' => (string) $row['title'],
                'description' => (string) $row['description'],
                'sort_order' => $index,
                'created_at' => $timestamp,
            ];
        }

        if ($curriculumRows !== []) {
            $this->curriculumItems->insertBatch($curriculumRows);
        }

        $capstoneRows = [];
        foreach ($sections['capstone_projects'] as $index => $row) {
            $capstoneRows[] = [
                'course_id' => $courseId,
                'title' => (string) $row['title'],
                'description' => (string) $row['description'],
                'sort_order' => $index,
                'created_at' => $timestamp,
            ];
        }

        if ($capstoneRows !== []) {
            $this->capstoneProjects->insertBatch($capstoneRows);
        }

        $audienceRows = [];
        foreach ($sections['audience_items'] as $index => $row) {
            $audienceRows[] = [
                'course_id' => $courseId,
                'title' => (string) $row['title'],
                'description' => (string) $row['description'],
                'sort_order' => $index,
                'created_at' => $timestamp,
            ];
        }

        if ($audienceRows !== []) {
            $this->audienceItems->insertBatch($audienceRows);
        }
    }

    private function clearSections(int $courseId): void
    {
        $this->quickInfos->where('course_id', $courseId)->delete();
        $this->masteryItems->where('course_id', $courseId)->delete();
        $this->highlights->where('course_id', $courseId)->delete();
        $this->curriculumItems->where('course_id', $courseId)->delete();
        $this->capstoneProjects->where('course_id', $courseId)->delete();
        $this->audienceItems->where('course_id', $courseId)->delete();
    }

    /**
     * @return array<string, mixed>
     */
    private function loadSections(int $courseId): array
    {
        $sections = [
            'quick_infos' => $this->quickInfos->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'mastery_items' => $this->masteryItems->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'highlights' => $this->highlights->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'curriculum_items' => $this->curriculumItems->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'capstone_projects' => $this->capstoneProjects->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'audience_items' => $this->audienceItems->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
        ];

        return $this->mergeEmptySectionDefaults($sections);
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultCourse(): array
    {
        return [
            'title' => '',
            'slug' => '',
            'tagline' => '',
            'hero_heading' => '',
            'hero_description' => '',
            'duration_text' => '',
            'schedule_text' => '',
            'mode_text' => '',
            'mastery_intro' => '',
            'highlights_intro' => '',
            'syllabus_button_label' => 'Download Detailed Syllabus',
            'syllabus_url' => '',
            'curriculum_intro' => '',
            'capstone_intro' => '',
            'audience_intro' => '',
            'enroll_heading' => 'Ready to enroll?',
            'enroll_description' => '',
            'enroll_primary_label' => '',
            'enroll_primary_url' => '',
            'enroll_secondary_label' => '',
            'enroll_secondary_url' => '',
            'banner_image' => '',
            'thumbnail_image' => '',
            'visibility' => 'hidden',
            'seo_meta_title' => '',
            'seo_meta_description' => '',
            'seo_meta_keywords' => '',
            'seo_canonical_url' => '',
            'seo_og_title' => '',
            'seo_og_description' => '',
            'seo_robots_index' => 1,
            'seo_robots_follow' => 1,
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function defaultSections(): array
    {
        return [
            'quick_infos' => [['icon_class' => 'bi bi-info-circle', 'label' => '', 'value' => '']],
            'mastery_items' => [['title' => '', 'description' => '']],
            'highlights' => [['highlight_text' => '']],
            'curriculum_items' => [['timeframe' => '', 'title' => '', 'description' => '']],
            'capstone_projects' => [['title' => '', 'description' => '']],
            'audience_items' => [['title' => '', 'description' => '']],
        ];
    }

    /**
     * @param array<string, mixed> $sections
     * @return array<string, mixed>
     */
    private function mergeEmptySectionDefaults(array $sections): array
    {
        $defaults = $this->defaultSections();

        foreach ($defaults as $key => $defaultRows) {
            if (! isset($sections[$key]) || ! is_array($sections[$key]) || $sections[$key] === []) {
                $sections[$key] = $defaultRows;
            }
        }

        return $sections;
    }
}
