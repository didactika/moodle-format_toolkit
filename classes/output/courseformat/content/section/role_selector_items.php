<?php
namespace format_vle\output\courseformat\content\section;

use renderable;
use templatable;
use renderer_base;

class role_selector_items implements \renderable, \templatable {
    public $roles;

    /** @var \section_info the course section class */
    protected $section;

    public function __construct(array $roles, $section) {
        $this->roles = $roles;
        $this->section = $section;
    }

    public function export_for_template(\renderer_base $output) {
        return [
            'roles' => $this->roles,
            'sectionid' => $this->section->id
        ];
    }
}
