
function toggle(source) {
    checkboxes = document.getElementsByName('check_selected_dynamic');

    for (var i = 0, n = checkboxes.length; i < n; i++) {
        checkboxes[i].checked = source.checked;
    }

}
      