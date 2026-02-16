<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateCoursesModuleTables extends Migration
{
    public function up()
    {
        $this->createCoursesTable();
        $this->createQuickInfosTable();
        $this->createMasteryItemsTable();
        $this->createHighlightsTable();
        $this->createCurriculumItemsTable();
        $this->createCapstoneProjectsTable();
        $this->createAudienceItemsTable();
    }

    public function down()
    {
        $this->forge->dropTable('course_audience_items', true);
        $this->forge->dropTable('course_capstone_projects', true);
        $this->forge->dropTable('course_curriculum_items', true);
        $this->forge->dropTable('course_highlights', true);
        $this->forge->dropTable('course_mastery_items', true);
        $this->forge->dropTable('course_quick_infos', true);
        $this->forge->dropTable('courses', true);
    }

    private function createCoursesTable(): void
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 200,
            ],
            'slug' => [
                'type' => 'VARCHAR',
                'constraint' => 220,
            ],
            'tagline' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'hero_heading' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'hero_description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'duration_text' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'null' => true,
            ],
            'schedule_text' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'null' => true,
            ],
            'mode_text' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'null' => true,
            ],
            'mastery_intro' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'highlights_intro' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'syllabus_button_label' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'default' => 'Download Detailed Syllabus',
            ],
            'syllabus_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'curriculum_intro' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'capstone_intro' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'audience_intro' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'enroll_heading' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'default' => 'Ready to enroll?',
            ],
            'enroll_description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'enroll_primary_label' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'enroll_primary_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'enroll_secondary_label' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'null' => true,
            ],
            'enroll_secondary_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'banner_image' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'thumbnail_image' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'visibility' => [
                'type' => 'ENUM',
                'constraint' => ['show', 'hidden'],
                'default' => 'hidden',
            ],
            'seo_meta_title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'seo_meta_description' => [
                'type' => 'VARCHAR',
                'constraint' => 320,
                'null' => true,
            ],
            'seo_meta_keywords' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'seo_canonical_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'seo_og_title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'seo_og_description' => [
                'type' => 'VARCHAR',
                'constraint' => 320,
                'null' => true,
            ],
            'seo_robots_index' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
            ],
            'seo_robots_follow' => [
                'type' => 'TINYINT',
                'constraint' => 1,
                'default' => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addUniqueKey('slug');
        $this->forge->addKey('visibility');
        $this->forge->createTable('courses', true);
    }

    private function createQuickInfosTable(): void
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'course_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'icon_class' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'null' => true,
            ],
            'label' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
            ],
            'value' => [
                'type' => 'VARCHAR',
                'constraint' => 190,
            ],
            'sort_order' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('course_id');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('course_quick_infos', true);
    }

    private function createMasteryItemsTable(): void
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'course_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 180,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'sort_order' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('course_id');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('course_mastery_items', true);
    }

    private function createHighlightsTable(): void
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'course_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'highlight_text' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
            ],
            'sort_order' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('course_id');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('course_highlights', true);
    }

    private function createCurriculumItemsTable(): void
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'course_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'timeframe' => [
                'type' => 'VARCHAR',
                'constraint' => 120,
                'null' => true,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 180,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'sort_order' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('course_id');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('course_curriculum_items', true);
    }

    private function createCapstoneProjectsTable(): void
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'course_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 180,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'sort_order' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('course_id');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('course_capstone_projects', true);
    }

    private function createAudienceItemsTable(): void
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'course_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 180,
            ],
            'description' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'sort_order' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'default' => new RawSql('CURRENT_TIMESTAMP'),
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('course_id');
        $this->forge->addForeignKey('course_id', 'courses', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('course_audience_items', true);
    }
}
