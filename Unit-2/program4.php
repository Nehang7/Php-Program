<?php
function pluginFeature() {
    echo "Plugin Feature Executed!";
}

if (function_exists("pluginFeature")) {
    pluginFeature();
} else {
    echo "Plugin not available!";
}
?>
