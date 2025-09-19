<?php





function hasPermission($sourceName, $permissions) {
    foreach ($permissions as $item) {
        if ($item['source_name'] === $sourceName && $item['permission'] == 1) {
            return true;
        }
    }
    return false;
}






?>