<?php

namespace format_vle\output\interfaces;

interface format_vle_export_templatable {
    public function export_for_group_name_view_template(\renderer_base $output);    
    
}
