<?php

namespace App\Controllers;

use App\Models\CourseAudienceItemModel;
use App\Models\CourseCapstoneProjectModel;
use App\Models\CourseCurriculumItemModel;
use App\Models\CourseHighlightModel;
use App\Models\CourseMasteryItemModel;
use App\Models\CourseModel;
use App\Models\CourseQuickInfoModel;
use App\Models\PageModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\ResponseInterface;
use Throwable;

class Pages extends BaseController
{
    private PageModel $pages;
    private CourseModel $courses;
    private CourseQuickInfoModel $quickInfos;
    private CourseMasteryItemModel $masteryItems;
    private CourseHighlightModel $highlights;
    private CourseCurriculumItemModel $curriculumItems;
    private CourseCapstoneProjectModel $capstoneProjects;
    private CourseAudienceItemModel $audienceItems;

    public function __construct()
    {
        $this->pages = new PageModel();
        $this->courses = new CourseModel();
        $this->quickInfos = new CourseQuickInfoModel();
        $this->masteryItems = new CourseMasteryItemModel();
        $this->highlights = new CourseHighlightModel();
        $this->curriculumItems = new CourseCurriculumItemModel();
        $this->capstoneProjects = new CourseCapstoneProjectModel();
        $this->audienceItems = new CourseAudienceItemModel();
    }

    public function home(): string
    {
        $data = $this->pages->get('home');

        if ($data === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        try {
            $data['courses'] = $this->courses->getVisibleCourses(6);
        } catch (Throwable $exception) {
            $data['courses'] = [];
            log_message('error', 'Unable to load courses for home page: {message}', ['message' => $exception->getMessage()]);
        }

        return view('pages/home', $data);
    }

    public function services(): string
    {
        return $this->render('services');
    }

    public function courses(): string
    {
        $data = $this->pages->get('courses');

        if ($data === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        try {
            $data['courses'] = $this->courses->getVisibleCourses();
        } catch (Throwable $exception) {
            $data['courses'] = [];
            log_message('error', 'Unable to load courses: {message}', ['message' => $exception->getMessage()]);
        }

        return view('pages/courses', $data);
    }

    public function courseDetails(?string $slug = null): ResponseInterface|string
    {
        $data = $this->pages->get('course_details');

        if ($data === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        $requestedSlug = trim((string) $slug);

        try {
            $course = null;

            if ($requestedSlug !== '') {
                $course = $this->courses->findVisibleBySlug($requestedSlug);

                if (! $course) {
                    throw PageNotFoundException::forPageNotFound();
                }
            } else {
                $course = $this->courses
                    ->where('visibility', 'show')
                    ->orderBy('created_at', 'desc')
                    ->first();
            }

            if (! $course) {
                return view('pages/course_details', $data);
            }

            if ($requestedSlug === '' && ! empty($course['slug'])) {
                return redirect()->to(site_url('courses/' . $course['slug']), 301);
            }

            $sections = $this->loadCourseSections((int) $course['id']);

            $seoTitle = trim((string) ($course['seo_meta_title'] ?? ''));
            $seoDescription = trim((string) ($course['seo_meta_description'] ?? ''));
            $seoKeywords = trim((string) ($course['seo_meta_keywords'] ?? ''));
            $canonicalUrl = trim((string) ($course['seo_canonical_url'] ?? ''));
            $ogTitle = trim((string) ($course['seo_og_title'] ?? ''));
            $ogDescription = trim((string) ($course['seo_og_description'] ?? ''));
            $courseSlug = trim((string) ($course['slug'] ?? ''));
            $courseUrl = $courseSlug !== '' ? site_url('courses/' . $courseSlug) : site_url('courses');
            $resolvedCanonicalUrl = $canonicalUrl !== '' ? $canonicalUrl : $courseUrl;

            $bannerImageUrl = $this->resolveCourseImageUrl($course['banner_image'] ?? null);
            $thumbnailImageUrl = $this->resolveCourseImageUrl($course['thumbnail_image'] ?? null);
            $socialImageUrl = $bannerImageUrl !== '' ? $bannerImageUrl : $thumbnailImageUrl;
            $resolvedMetaDescription = $seoDescription !== '' ? $seoDescription : trim((string) ($course['hero_description'] ?? ''));

            $metaRobots = ((int) ($course['seo_robots_index'] ?? 1) === 1 ? 'index' : 'noindex')
                . ','
                . ((int) ($course['seo_robots_follow'] ?? 1) === 1 ? 'follow' : 'nofollow');

            $data = array_merge($data, [
                'title' => $seoTitle !== '' ? $seoTitle : ((string) ($course['title'] ?? 'Course') . ' | GoPHP'),
                'metaDescription' => $resolvedMetaDescription,
                'metaKeywords' => $seoKeywords,
                'canonicalUrl' => $resolvedCanonicalUrl,
                'metaRobots' => $metaRobots,
                'ogTitle' => $ogTitle !== '' ? $ogTitle : (string) ($course['title'] ?? ''),
                'ogDescription' => $ogDescription !== ''
                    ? $ogDescription
                    : $resolvedMetaDescription,
                'ogImage' => $socialImageUrl,
                'ogType' => 'article',
                'ogSiteName' => 'GoPHP',
                'twitterCard' => $socialImageUrl !== '' ? 'summary_large_image' : 'summary',
                'twitterTitle' => $ogTitle !== '' ? $ogTitle : (string) ($course['title'] ?? ''),
                'twitterDescription' => $ogDescription !== '' ? $ogDescription : $resolvedMetaDescription,
                'twitterImage' => $socialImageUrl,
                'course' => $course,
                'courseUrl' => $courseUrl,
                'quickInfos' => $sections['quickInfos'],
                'masteryItems' => $sections['masteryItems'],
                'highlightItems' => $sections['highlightItems'],
                'curriculumItems' => $sections['curriculumItems'],
                'capstoneProjects' => $sections['capstoneProjects'],
                'audienceItems' => $sections['audienceItems'],
                'structuredData' => $this->buildCourseStructuredData(
                    $course,
                    $sections,
                    $resolvedCanonicalUrl,
                    $socialImageUrl
                ),
            ]);

            return view('pages/course_details_dynamic', $data);
        } catch (PageNotFoundException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            log_message('error', 'Unable to load course details: {message}', ['message' => $exception->getMessage()]);

            return view('pages/course_details', $data);
        }
    }

    public function learningPaths(): string
    {
        return $this->render('learning_paths');
    }

    public function projects(): string
    {
        return $this->render('projects');
    }

    public function contact(): string
    {
        return $this->render('contact');
    }

    private function render(string $view): string
    {
        $data = $this->pages->get($view);

        if ($data === null) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('pages/' . $view, $data);
    }

    /**
     * @return array<string, array<int, array<string, mixed>>>
     */
    private function loadCourseSections(int $courseId): array
    {
        return [
            'quickInfos' => $this->quickInfos->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'masteryItems' => $this->masteryItems->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'highlightItems' => $this->highlights->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'curriculumItems' => $this->curriculumItems->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'capstoneProjects' => $this->capstoneProjects->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
            'audienceItems' => $this->audienceItems->where('course_id', $courseId)->orderBy('sort_order', 'asc')->findAll(),
        ];
    }

    /**
     * @param array<string, mixed> $course
     * @param array<string, array<int, array<string, mixed>>> $sections
     * @return list<array<string, mixed>>
     */
    private function buildCourseStructuredData(
        array $course,
        array $sections,
        string $canonicalUrl,
        string $imageUrl = ''
    ): array {
        $courseName = trim((string) ($course['title'] ?? 'GoPHP Course'));
        $description = trim((string) ($course['seo_meta_description'] ?? ''));
        if ($description === '') {
            $description = trim((string) ($course['hero_description'] ?? ''));
        }

        if ($description === '') {
            $description = $courseName . ' training by GoPHP.';
        }

        $courseSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'Course',
            '@id' => $canonicalUrl . '#course',
            'name' => $courseName,
            'description' => $description,
            'url' => $canonicalUrl,
            'provider' => [
                '@type' => 'Organization',
                'name' => 'GoPHP',
                'url' => site_url(),
            ],
        ];

        if ($imageUrl !== '') {
            $courseSchema['image'] = $imageUrl;
        }

        $courseMode = trim((string) ($course['mode_text'] ?? ''));
        if ($courseMode !== '') {
            $courseSchema['courseMode'] = $courseMode;
        }

        $audienceSchema = [];
        foreach ($sections['audienceItems'] ?? [] as $item) {
            $audienceType = trim((string) ($item['title'] ?? ''));
            if ($audienceType === '') {
                continue;
            }

            $audienceSchema[] = [
                '@type' => 'Audience',
                'audienceType' => $audienceType,
            ];
        }

        if ($audienceSchema !== []) {
            $courseSchema['audience'] = $audienceSchema;
        }

        $webPageSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'WebPage',
            '@id' => $canonicalUrl . '#webpage',
            'url' => $canonicalUrl,
            'name' => $courseName . ' | GoPHP',
            'description' => $description,
            'isPartOf' => [
                '@type' => 'WebSite',
                'name' => 'GoPHP',
                'url' => site_url(),
            ],
            'about' => ['@id' => $canonicalUrl . '#course'],
        ];

        if ($imageUrl !== '') {
            $webPageSchema['primaryImageOfPage'] = $imageUrl;
        }

        $breadcrumbSchema = [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            '@id' => $canonicalUrl . '#breadcrumbs',
            'itemListElement' => [
                [
                    '@type' => 'ListItem',
                    'position' => 1,
                    'name' => 'Home',
                    'item' => site_url(),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 2,
                    'name' => 'Courses',
                    'item' => site_url('courses'),
                ],
                [
                    '@type' => 'ListItem',
                    'position' => 3,
                    'name' => $courseName,
                    'item' => $canonicalUrl,
                ],
            ],
        ];

        $schemas = [$courseSchema, $webPageSchema, $breadcrumbSchema];

        $curriculumElements = [];
        foreach ($sections['curriculumItems'] ?? [] as $item) {
            $itemName = trim((string) ($item['title'] ?? ''));
            if ($itemName === '') {
                continue;
            }

            $listItem = [
                '@type' => 'ListItem',
                'position' => count($curriculumElements) + 1,
                'name' => $itemName,
            ];

            $itemDescription = trim((string) ($item['description'] ?? ''));
            if ($itemDescription !== '') {
                $listItem['description'] = $itemDescription;
            }

            $curriculumElements[] = $listItem;
        }

        if ($curriculumElements !== []) {
            $schemas[] = [
                '@context' => 'https://schema.org',
                '@type' => 'ItemList',
                '@id' => $canonicalUrl . '#curriculum',
                'name' => $courseName . ' curriculum',
                'itemListElement' => $curriculumElements,
            ];
        }

        return $schemas;
    }

    private function resolveCourseImageUrl(?string $storedImage): string
    {
        $imagePath = trim((string) $storedImage);
        if ($imagePath === '') {
            return '';
        }

        if (preg_match('#^https?://#i', $imagePath) === 1) {
            return $imagePath;
        }

        $normalizedPath = ltrim(str_replace('\\', '/', $imagePath), '/');

        return base_url('uploads/courses/' . $normalizedPath);
    }
}
