function initTabs() {
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const target = this.dataset.tab;
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            this.classList.add('active');
            const panel = document.getElementById(target);
            if (panel) panel.classList.add('active');
        });
    });
}

/* Modal */
function openModal(id)  { document.getElementById(id)?.classList.add('active');    }
function closeModal(id) { document.getElementById(id)?.classList.remove('active'); }

document.addEventListener('click', e => {
    if (e.target.classList.contains('modal-overlay')) e.target.classList.remove('active');
});
document.addEventListener('keydown', e => {
    if (e.key === 'Escape')
        document.querySelectorAll('.modal-overlay.active').forEach(m => m.classList.remove('active'));
});

/* Subject Chip Picker */
function initSubjectPickers() {
    document.querySelectorAll('[data-picker]').forEach(container => {
        const min       = parseInt(container.dataset.min  || 1);
        const max       = parseInt(container.dataset.max  || 99);
        const counterId = container.dataset.counter;
        const formId    = container.dataset.form;
        const inputName = container.dataset.inputName || 'subjects[]';
        const mode      = container.dataset.picker;   // 'profile' or 'group'

        const chips     = container.querySelectorAll('.subject-chip');
        const counter   = counterId ? document.getElementById(counterId) : null;
        const form      = formId    ? document.getElementById(formId)    : null;

        function getSelected() {
            return [...chips].filter(c => c.classList.contains('selected'));
        }

        function updateCounter() {
            if (!counter) return;
            const n = getSelected().length;
            counter.textContent = `${n} selected`;
            if (n < min) {
                counter.className = 'picker-counter warning';
                counter.textContent = `${n} selected — pick at least ${min}`;
            } else if (n > max) {
                counter.className = 'picker-counter warning';
                counter.textContent = `${n} selected — maximum is ${max}`;
            } else {
                counter.className = 'picker-counter valid';
                counter.textContent = `${n} selected ✓`;
            }
        }

        function syncHiddenInputs() {
            if (!form) return;
            // Remove old hidden inputs for this picker
            form.querySelectorAll(`input[data-picker="${mode}"]`).forEach(i => i.remove());
            getSelected().forEach(chip => {
                const input = document.createElement('input');
                input.type  = 'hidden';
                input.name  = inputName;
                input.value = chip.dataset.value;
                input.dataset.picker = mode;
                form.appendChild(input);
            });
        }

        chips.forEach(chip => {
            // If already selected (pre-filled on profile edit), style it
            if (chip.classList.contains('selected') && mode === 'group') {
                chip.classList.add('group-mode');
            }

            chip.addEventListener('click', () => {
                const isSelected = chip.classList.contains('selected');

                if (!isSelected && getSelected().length >= max) {
                    // Flash the counter red
                    if (counter) {
                        counter.classList.add('warning');
                        setTimeout(() => updateCounter(), 1000);
                    }
                    return; // Don't allow selecting more than max
                }

                chip.classList.toggle('selected');
                if (mode === 'group') chip.classList.toggle('group-mode', chip.classList.contains('selected'));

                updateCounter();
                syncHiddenInputs();
            });
        });

        updateCounter();
        syncHiddenInputs();
    });
}

/* Live Search / Filter */
function initSearch() {
    const searchInput   = document.getElementById('searchInput');
    const cards         = document.querySelectorAll('.group-card[data-name]');

    function filterCards() {
        const keyword = searchInput?.value.toLowerCase() || '';
        let visible = 0;

        cards.forEach(card => {
            const name    = (card.dataset.name    || '').toLowerCase();
            const subjects = (card.dataset.subjects || '').toLowerCase();
            const desc    = (card.dataset.desc    || '').toLowerCase();
            const matches = !keyword || name.includes(keyword) || subjects.includes(keyword) || desc.includes(keyword);
            card.style.display = matches ? '' : 'none';
            if (matches) visible++;
        });

        const empty = document.getElementById('emptyState');
        if (empty) empty.style.display = visible === 0 ? 'block' : 'none';
    }

    searchInput?.addEventListener('input', filterCards);
}

/* Scroll chat to bottom */
function scrollChat() {
    const c = document.querySelector('.chat-messages');
    if (c) c.scrollTop = c.scrollHeight;
}

/* Auto-dismiss alerts */
function initAlerts() {
    document.querySelectorAll('.alert').forEach(a => {
        setTimeout(() => {
            a.style.transition = 'opacity 0.4s';
            a.style.opacity    = '0';
            setTimeout(() => a.remove(), 400);
        }, 4000);
    });
}

/* Confirm leave  */
function confirmLeave(e) {
    if (!confirm('Are you sure you want to leave this group?')) e.preventDefault();
}

/* Subject tag render */
function renderSubjectTags() {
    document.querySelectorAll('[data-subject-tags]').forEach(el => {
        const subjects = el.dataset.subjectTags.split('||').map(s => s.trim()).filter(Boolean);
        el.innerHTML = subjects.map(s => `<span class="subject-tag">${s}</span>`).join('');
    });
}

/* Capacity bar */
function initCapacityBars() {
    document.querySelectorAll('.capacity-bar-fill').forEach(bar => {
        const pct = parseFloat(bar.dataset.pct || 0);
        bar.style.width = pct + '%';
        if (pct >= 100) bar.classList.add('full');
    });
}

/* DOM Ready */
document.addEventListener('DOMContentLoaded', () => {
    initTabs();
    initSearch();
    initAlerts();
    initSubjectPickers();
    renderSubjectTags();
    initCapacityBars();
    scrollChat();
});
