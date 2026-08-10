document.addEventListener('DOMContentLoaded', function () {
    var searchInput = document.getElementById('access-search');
    var clearBtn = document.getElementById('access-clear');
    var noResults = document.getElementById('no-results');
    var noResultsTerm = document.getElementById('no-results-term');
    var selectedCountEl = document.getElementById('selected-count');
    var visibleCountEl = document.getElementById('visible-count');
    var groups = Array.prototype.slice.call(document.querySelectorAll('tbody.app-group'));

    function visibleSubs(group) {
        return Array.prototype.slice.call(group.querySelectorAll('input.sub-check'))
            .filter(function (chk) { return chk.closest('tr.sub-row').style.display !== 'none'; });
    }

    function countSelected() {
        var checked = document.querySelectorAll('input.sub-check:checked').length;
        if (selectedCountEl) {
            selectedCountEl.textContent = checked === 0 ? 'Belum ada yang dipilih' : checked + ' dipilih';
        }
    }

    function refreshGroup(group) {
        var checks = visibleSubs(group);
        var checked = checks.filter(function (c) { return c.checked; });
        var appCheck = group.querySelector('input.app-check');
        var any = checked.length > 0;
        var all = checks.length > 0 && checked.length === checks.length;

        appCheck.checked = all;
        appCheck.indeterminate = any && !all;

        var label = group.querySelector('[data-app-count]');
        if (label) {
            label.textContent = checked.length + '/' + checks.length + ' dipilih';
            label.classList.toggle('is-full', all);
        }
    }

    function refreshAll() {
        groups.forEach(refreshGroup);
        countSelected();
    }

    function applyFilter() {
        var term = (searchInput.value || '').toLowerCase().trim();
        var anyVisible = false;
        var visibleTotal = 0;

        groups.forEach(function (group) {
            var groupName = group.getAttribute('data-app-name') || '';
            var rows = Array.prototype.slice.call(group.querySelectorAll('tr.sub-row'));
            var visibleInGroup = 0;

            rows.forEach(function (row) {
                var show = !term ||
                    (row.getAttribute('data-sub-name') || '').indexOf(term) !== -1 ||
                    (row.getAttribute('data-app-name') || '').indexOf(term) !== -1;
                row.style.display = show ? '' : 'none';
                if (show) visibleInGroup++;
            });

            var head = group.querySelector('tr.app-group-head');
            var headShow = !term || groupName.indexOf(term) !== -1 || visibleInGroup > 0;
            head.style.display = headShow ? '' : 'none';
            if (headShow) anyVisible = true;
            visibleTotal += visibleInGroup;
        });

        if (noResults) {
            noResults.hidden = !term || anyVisible;
            if (noResultsTerm) noResultsTerm.textContent = searchInput.value;
        }

        if (visibleCountEl) {
            var total = document.querySelectorAll('tr.sub-row').length;
            visibleCountEl.hidden = !term;
            visibleCountEl.textContent = visibleTotal + ' / ' + total + ' opsi';
        }

        if (clearBtn) {
            clearBtn.hidden = !(searchInput.value || '').length;
        }

        refreshAll();
    }

    function clearSearch() {
        if (searchInput) searchInput.value = '';
        applyFilter();
        if (searchInput) searchInput.focus();
    }

    if (searchInput) {
        searchInput.addEventListener('input', applyFilter);
    }

    if (clearBtn) {
        clearBtn.addEventListener('click', clearSearch);
    }

    document.querySelectorAll('input.app-check').forEach(function (appCheck) {
        appCheck.addEventListener('change', function () {
            var group = appCheck.closest('tbody.app-group');
            if (group) {
                visibleSubs(group).forEach(function (sub) { sub.checked = appCheck.checked; });
                refreshGroup(group);
                countSelected();
            }
        });
    });

    document.querySelectorAll('input.sub-check').forEach(function (sub) {
        sub.addEventListener('change', function () {
            var group = sub.closest('tbody.app-group');
            if (group) {
                refreshGroup(group);
                countSelected();
            }
        });
    });

    refreshAll();

    var atasanPanel = document.getElementById('atasan-panel');
    var atasanToggle = document.getElementById('atasan-toggle');
    var atasanStatus = document.getElementById('atasan-status');
    var atasanCountChip = document.getElementById('atasan-count-chip');
    var atasanChips = document.getElementById('atasan-chips');
    var atasanChecks = Array.prototype.slice.call(document.querySelectorAll('input[name="atasan_ids[]"]'));

    function escapeHtml(value) {
        var div = document.createElement('div');
        div.textContent = value;
        return div.innerHTML;
    }

    function refreshAtasan() {
        var selected = atasanChecks.filter(function (c) { return c.checked; });

        if (atasanCountChip) {
            atasanCountChip.textContent = selected.length + ' dipilih';
            atasanCountChip.classList.toggle('is-full', selected.length === atasanChecks.length && selected.length > 0);
        }

        if (atasanStatus) {
            atasanStatus.textContent = selected.length === 0
                ? 'Semua atasan yang dipilih wajib menyetujui (reject satu = gagal semua).'
                : selected.length + ' atasan dipilih:';
        }

        if (atasanChips) {
            atasanChips.innerHTML = '';
            selected.forEach(function (c) {
                var name = c.getAttribute('data-name') || '';
                var btn = document.createElement('button');
                btn.type = 'button';
                btn.className = 'atasan-chip';
                btn.setAttribute('aria-label', 'Hapus ' + name + ' dari daftar');
                btn.innerHTML = '<span class="chip-avatar">' + escapeHtml(name.charAt(0).toUpperCase()) + '</span>' +
                    '<span class="chip-label">' + escapeHtml(name) + '</span>' +
                    '<span class="chip-x" aria-hidden="true">&times;</span>';
                btn.addEventListener('click', function () {
                    c.checked = false;
                    refreshAtasan();
                });
                atasanChips.appendChild(btn);
            });
        }
    }

    if (atasanToggle && atasanPanel) {
        atasanToggle.addEventListener('click', function () {
            var open = atasanPanel.classList.toggle('open');
            atasanToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    atasanChecks.forEach(function (c) {
        c.addEventListener('change', refreshAtasan);
    });

    refreshAtasan();
});