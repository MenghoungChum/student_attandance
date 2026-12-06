(function () {
    'use strict';

    var sidebar = document.getElementById('sidebar');
    var overlay = document.getElementById('sidebarOverlay');
    var toggle = document.getElementById('sidebarToggle');

    function closeSidebar() {
        if (sidebar) {
            sidebar.classList.remove('show');
        }
        if (overlay) {
            overlay.classList.remove('show');
        }
    }

    if (toggle) {
        toggle.addEventListener('click', function () {
            if (sidebar) {
                sidebar.classList.toggle('show');
            }
            if (overlay) {
                overlay.classList.toggle('show');
            }
        });
    }

    if (overlay) {
        overlay.addEventListener('click', closeSidebar);
    }

    function syncReason(studentId) {
        var permission = document.getElementById('permission_' + studentId);
        var reason = document.querySelector('.reason-input[data-student-id="' + studentId + '"]');

        if (!reason) {
            return;
        }

        var requiresReason = !!(permission && permission.checked);

        reason.disabled = !requiresReason;
        reason.required = requiresReason;

        if (!requiresReason) {
            reason.value = '';
        }
    }

    var radios = document.querySelectorAll('input[name^="status["]');
    radios.forEach(function (radio) {
        radio.addEventListener('change', function () {
            var match = radio.name.match(/status\[(\d+)\]/);
            if (match) {
                syncReason(match[1]);
            }
        });
    });
})();
