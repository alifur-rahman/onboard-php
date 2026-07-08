(function() {
    'use strict';

    // ===== SIDEBAR NAVIGATION =====
    const navLinks = document.querySelectorAll('.sidebar-nav a');
    navLinks.forEach(link => {
        link.addEventListener('click', function() {
            navLinks.forEach(l => l.classList.remove('active'));
            this.classList.add('active');
        });
    });

    // ===== MODAL =====
    window.openModal = function(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.add('open');
            document.body.style.overflow = 'hidden';
        }
    };

    window.closeModal = function(id) {
        const modal = document.getElementById(id);
        if (modal) {
            modal.classList.remove('open');
            document.body.style.overflow = '';
        }
    };

    document.querySelectorAll('.modal-overlay').forEach(modal => {
        modal.addEventListener('click', function(e) {
            if (e.target === this) {
                this.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    });

    document.querySelectorAll('.modal-close').forEach(btn => {
        btn.addEventListener('click', function() {
            const modal = this.closest('.modal-overlay');
            if (modal) {
                modal.classList.remove('open');
                document.body.style.overflow = '';
            }
        });
    });

    // ===== NOTIFICATION DROPDOWN =====
    const notifBtn = document.querySelector('.notification-btn');
    const notifDropdown = document.getElementById('notificationDropdown');

    if (notifBtn && notifDropdown) {
        notifBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            notifDropdown.classList.toggle('open');
        });

        document.addEventListener('click', function(e) {
            if (!notifDropdown.contains(e.target) && e.target !== notifBtn) {
                notifDropdown.classList.remove('open');
            }
        });
    }

    // ===== RATING INPUTS =====
    document.querySelectorAll('.rating-group input').forEach(input => {
        input.addEventListener('change', function() {
            const row = this.closest('tr');
            if (row) {
                const questionCell = row.querySelector('td:first-child');
                if (questionCell) {
                    const qId = this.name.replace('rating_', '');
                    const score = this.value;
                    console.log('Question ' + qId + ' rated: ' + score);
                }
            }
            updateScoreSummary();
        });
    });

    // ===== SCORE CALCULATION =====
    function updateScoreSummary() {
        const sections = document.querySelectorAll('.appraisal-section');
        let totalWeighted = 0;
        let totalWeight = 0;
        const overallEl = document.getElementById('overallScore');

        sections.forEach(section => {
            const ratings = section.querySelectorAll('.rating-group input:checked');
            const questions = section.querySelectorAll('.rating-group');
            let sectionScore = 0;
            let sectionCount = 0;

            ratings.forEach(r => {
                sectionScore += parseInt(r.value);
                sectionCount++;
            });

            if (sectionCount > 0) {
                const avg = sectionScore / sectionCount;
                const weightText = section.querySelector('.weight-badge');
                let weight = 1;
                if (weightText) {
                    const match = weightText.textContent.match(/(\d+)/);
                    if (match) weight = parseInt(match[1]) / 100;
                }
                totalWeighted += avg * weight;
                totalWeight += weight;

                const avgEl = section.querySelector('.section-avg');
                if (avgEl) {
                    avgEl.textContent = avg.toFixed(1) + ' / 5';
                }
            }
        });

        if (totalWeight > 0 && overallEl) {
            const overall = totalWeighted / totalWeight;
            overallEl.textContent = overall.toFixed(2);

            const scoreBar = document.getElementById('scoreBar');
            if (scoreBar) {
                const pct = (overall / 5) * 100;
                scoreBar.style.width = pct + '%';
                scoreBar.className = 'bar-fill';
                if (overall >= 3.5) scoreBar.classList.add('green');
                else if (overall >= 2.5) scoreBar.classList.add('yellow');
                else scoreBar.classList.add('red');
            }
        }
    }

    // ===== RECOMMENDATION SELECTION =====
    document.querySelectorAll('input[name="recommendation"]').forEach(input => {
        input.addEventListener('change', function() {
            const extSection = document.getElementById('extendSection');
            const transferSection = document.getElementById('transferSection');
            if (extSection) extSection.style.display = 'none';
            if (transferSection) transferSection.style.display = 'none';

            if (this.value === 'Extend') {
                if (extSection) extSection.style.display = 'block';
            } else if (this.value === 'Transfer') {
                if (transferSection) transferSection.style.display = 'block';
            }
        });
    });

    // ===== LETTER PREVIEW TOGGLE =====
    const previewBtn = document.getElementById('previewLetterBtn');
    const editBtn = document.getElementById('editLetterBtn');
    const editorArea = document.getElementById('templateEditor');
    const previewArea = document.getElementById('letterPreviewArea');

    if (previewBtn && editorArea && previewArea) {
        previewBtn.addEventListener('click', function() {
            const content = editorArea.value;
            previewArea.innerHTML = content.replace(/\n/g, '<br>');
            editorArea.style.display = 'none';
            previewArea.style.display = 'block';
            previewBtn.style.display = 'none';
            if (editBtn) editBtn.style.display = 'inline-flex';
        });
    }

    if (editBtn && editorArea && previewArea) {
        editBtn.addEventListener('click', function() {
            editorArea.style.display = 'block';
            previewArea.style.display = 'none';
            editBtn.style.display = 'none';
            if (previewBtn) previewBtn.style.display = 'inline-flex';
        });
    }

    // ===== MERGE TAG INSERTION =====
    document.querySelectorAll('.merge-tag').forEach(tag => {
        tag.addEventListener('click', function() {
            const editor = document.getElementById('templateEditor');
            if (editor) {
                const tagText = this.textContent.trim();
                const start = editor.selectionStart;
                const end = editor.selectionEnd;
                const text = editor.value;
                editor.value = text.substring(0, start) + tagText + text.substring(end);
                editor.selectionStart = editor.selectionEnd = start + tagText.length;
                editor.focus();
            }
        });
    });

    // ===== TEMPLATE SELECTION =====
    const templateSelect = document.getElementById('templateSelect');
    if (templateSelect) {
        templateSelect.addEventListener('change', function() {
            const editor = document.getElementById('templateEditor');
            const previewContent = document.getElementById('previewContent');
            if (editor && previewContent) {
                const selectedOption = this.options[this.selectedIndex];
                const sampleContent = selectedOption.getAttribute('data-content') || '';

                if (sampleContent) {
                    editor.value = sampleContent;
                    // Re-render preview
                    previewContent.innerHTML = sampleContent.replace(/\n/g, '<br>');
                    updateLetterPreview();
                }
            }
        });
    }

    // ===== LETTER NUMBER AUTO GENERATION =====
    function generateLetterNo() {
        const year = new Date().getFullYear();
        const random = String(Math.floor(Math.random() * 999999)).padStart(6, '0');
        return 'CONF/' + year + '/' + random;
    }

    const letterNoField = document.getElementById('letterNo');
    if (letterNoField && !letterNoField.value) {
        letterNoField.value = generateLetterNo();
    }

    // ===== UPDATE LETTER PREVIEW =====
    function updateLetterPreview() {
        const previewContent = document.getElementById('previewContent');
        const editor = document.getElementById('templateEditor');
        if (previewContent && editor) {
            previewContent.innerHTML = editor.value.replace(/\n/g, '<br>');
        }
    }

    const editorEl = document.getElementById('templateEditor');
    if (editorEl) {
        editorEl.addEventListener('input', updateLetterPreview);
    }

    // ===== SEARCH TABLE =====
    document.querySelectorAll('.search-box input').forEach(input => {
        input.addEventListener('input', function() {
            const query = this.value.toLowerCase();
            const table = this.closest('.card').querySelector('table');
            if (!table) return;

            const rows = table.querySelectorAll('tbody tr');
            rows.forEach(row => {
                let found = false;
                row.querySelectorAll('td').forEach(cell => {
                    if (cell.textContent.toLowerCase().includes(query)) {
                        found = true;
                    }
                });
                row.style.display = found ? '' : 'none';
            });
        });
    });

    // ===== PRINT FUNCTION =====
    window.printLetter = function() {
        window.print();
    };

    // ===== DOWNLOAD PDF (simulate) =====
    window.downloadPDF = function() {
        alert('PDF generated and ready for download.\n\nIn production, this will generate a server-side PDF using DOMPDF or similar library.');
    };

    // ===== SEND EMAIL (simulate) =====
    window.sendEmail = function() {
        alert('Email sent to employee with confirmation letter attached.\n\nIn production, this will use the email module.');
    };

    // ===== SEND WHATSAPP (simulate) =====
    window.sendWhatsApp = function() {
        alert('WhatsApp notification sent.\n\nIn production, this will use the WhatsApp API.');
    };

    // ===== DIGITAL SIGNATURE (simulate) =====
    window.addSignature = function() {
        alert('Digital signature added.\n\nIn production, this will integrate with a digital signature service.');
    };

    // ===== SUBMIT FORM =====
    document.querySelectorAll('form').forEach(form => {
        form.addEventListener('submit', function(e) {
            e.preventDefault();
            const btn = this.querySelector('[type="submit"]');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = 'Processing...';
            }
            setTimeout(() => {
                alert('Form submitted successfully.\n\nIn production, this will save to the database.');
                if (btn) {
                    btn.disabled = false;
                    btn.innerHTML = btn.getAttribute('data-original') || 'Submit';
                }
            }, 1500);
        });
    });

    // ===== STATUS COLORS FOR DAYS REMAINING =====
    document.querySelectorAll('.days-remaining').forEach(el => {
        const days = parseInt(el.textContent);
        if (!isNaN(days)) {
            const dot = el.closest('tr')?.querySelector('.status-dot');
            if (dot) {
                if (days <= 0) {
                    dot.className = 'status-dot red';
                    el.style.color = 'var(--danger)';
                    el.style.fontWeight = '600';
                } else if (days <= 15) {
                    dot.className = 'status-dot red';
                } else if (days <= 30) {
                    dot.className = 'status-dot yellow';
                } else {
                    dot.className = 'status-dot green';
                }
            }
        }
    });

    // ===== TABBED INTERFACE =====
    document.querySelectorAll('.tab-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const parent = this.closest('.tabs');
            if (!parent) return;
            parent.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            this.classList.add('active');
            const target = this.getAttribute('data-tab');
            parent.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
            const panel = document.getElementById(target);
            if (panel) panel.classList.add('active');
        });
    });

    // ===== INIT SCORE ON LOAD =====
    document.addEventListener('DOMContentLoaded', function() {
        updateScoreSummary();
    });

    // ===== DYNAMIC CATEGORY LOADING (AJAX) =====
    window.loadCategories = function(callback) {
        const container = document.getElementById('categoryContainer');
        if (!container) { if (callback) callback(); return; }

        const bgColors = ['#e8f0fe', '#e6f4ea', '#fef7e0', '#f3e8fd', '#fce8e6', '#fff3e0', '#e0f7fa', '#f1f8e9', '#fbe9e7', '#e8eaf6'];

        loadCategoriesAndQuestions(function(data) {
            if (!data || data.length === 0) {
                container.innerHTML = '<div class="alert alert-info">No appraisal categories configured. Please add categories in the database.</div>';
                if (callback) callback();
                return;
            }

            container.innerHTML = '';
            data.forEach(function(cat, ci) {
                const section = document.createElement('div');
                section.className = 'appraisal-section';
                let questionsHTML = '';
                if (cat.questions && cat.questions.length > 0) {
                    questionsHTML = cat.questions.map(function(q) {
                        const qId = 'rating_' + q.id;
                        return '<tr>' +
                            '<td>' + q.question + '</td>' +
                            '<td>' +
                                '<div class="rating-group rating-sm">' +
                                    [5,4,3,2,1].map(function(r) {
                                        return '<input type="radio" name="' + qId + '" id="' + qId + '_' + r + '" value="' + r + '">' +
                                            '<label for="' + qId + '_' + r + '">' + r + '</label>';
                                    }).join('') +
                                '</div>' +
                            '</td>' +
                            '<td><input type="text" name="comment_' + q.id + '" class="form-control" placeholder="Optional comments..." style="min-width:120px"></td>' +
                        '</tr>';
                    }).join('');
                }

                section.innerHTML =
                    '<div class="section-header" style="background:' + bgColors[ci % bgColors.length] + '">' +
                        '<span>' + cat.category_name + '</span>' +
                        '<span class="weight-badge">Weight: ' + cat.weight + '% | Avg: <span class="section-avg">-</span></span>' +
                    '</div>' +
                    '<div class="section-body">' +
                        '<table class="appraisal-table">' +
                            '<thead><tr><th style="width:40%">Question</th><th style="width:35%">Rating (1-5)</th><th>Comments</th></tr></thead>' +
                            '<tbody>' + (questionsHTML || '<tr><td colspan="3" class="text-muted">No questions configured for this category.</td></tr>') + '</tbody>' +
                        '</table>' +
                    '</div>';
                container.appendChild(section);
            });

            document.querySelectorAll('.rating-group input').forEach(function(input) {
                input.addEventListener('change', function() {
                    updateScoreSummary();
                });
            });

            updateScoreSummary();
            if (callback) callback();
        });
    };

    window.loadCategoriesAndQuestions = function(callback) {
        if (typeof ajaxRequest !== 'undefined') {
            ajaxRequest(BASE_URL + '/actions/ajax_handler.php', 'POST',
                { action: 'load_categories' },
                function(response) {
                    if (response.success && typeof callback === 'function') {
                        callback(response.data);
                    } else if (typeof callback === 'function') {
                        callback(null);
                    }
                }
            );
        } else {
            if (typeof callback === 'function') callback(null);
        }
    };

    // ===== SEARCHABLE SELECT =====
    document.querySelectorAll('.searchable-select').forEach(container => {
        const control = container.querySelector('.ss-control');
        const dropdown = container.querySelector('.ss-dropdown');
        const searchInput = container.querySelector('.ss-search input');
        const options = container.querySelectorAll('.ss-option');
        const placeholder = container.querySelector('.ss-placeholder');

        control.addEventListener('click', function(e) {
            e.stopPropagation();
            document.querySelectorAll('.searchable-select.open').forEach(s => {
                if (s !== container) s.classList.remove('open');
            });
            container.classList.toggle('open');
            if (container.classList.contains('open')) {
                setTimeout(() => searchInput?.focus(), 50);
            }
        });

        document.addEventListener('click', function() {
            container.classList.remove('open');
        });

        dropdown.addEventListener('click', function(e) {
            e.stopPropagation();
        });

        options.forEach(opt => {
            opt.addEventListener('click', function() {
                options.forEach(o => o.classList.remove('selected'));
                this.classList.add('selected');
                placeholder.textContent = this.textContent;
                placeholder.style.color = 'var(--gray-900)';
                container.classList.remove('open');
                container.dataset.value = this.dataset.value;
            });
        });

        if (searchInput) {
            searchInput.addEventListener('input', function() {
                const q = this.value.toLowerCase();
                options.forEach(o => {
                    o.style.display = o.textContent.toLowerCase().includes(q) ? '' : 'none';
                });
            });
        }
    });

    // ===== TAG INPUT =====
    document.querySelectorAll('.tag-input-wrapper').forEach(wrapper => {
        const input = wrapper.querySelector('.tag-input');
        const container = wrapper.querySelector('.tags-container');

        function addTag(text) {
            const tag = text.trim();
            if (!tag) return;
            const existing = container.querySelectorAll('.tag');
            for (let t of existing) {
                if (t.textContent.replace(/×/g, '').trim().toLowerCase() === tag.toLowerCase()) return;
            }
            const tagEl = document.createElement('span');
            tagEl.className = 'tag';
            tagEl.innerHTML = tag + '<span class="tag-remove">&times;</span>';
            tagEl.querySelector('.tag-remove').addEventListener('click', function() {
                tagEl.remove();
            });
            container.appendChild(tagEl);
        }

        input.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ',') {
                e.preventDefault();
                const val = this.value.replace(/,/g, '').trim();
                if (val) {
                    addTag(val);
                    this.value = '';
                }
            }
        });

        input.addEventListener('blur', function() {
            const val = this.value.replace(/,/g, '').trim();
            if (val) {
                addTag(val);
                this.value = '';
            }
        });

        wrapper.addEventListener('click', function(e) {
            if (e.target === wrapper || e.target === container) {
                input.focus();
            }
        });
    });

    // ===== POSITION DETAIL =====
    window.openPositionDetail = function(title, dept, headcount, filled, status, priority) {
        document.getElementById('posTitle').textContent = title;
        document.getElementById('posDept').textContent = dept;
        document.getElementById('posHeadcount').textContent = headcount;
        document.getElementById('posFilled').textContent = filled;
        document.getElementById('posVacancies').textContent = headcount - filled;
        document.getElementById('posStatus').innerHTML = '<span class="badge badge-' +
            (status === 'Active' ? 'in-progress' : status.toLowerCase()) + '">' + status + '</span>';
        document.getElementById('posPriority').innerHTML = '<span class="badge badge-' +
            (priority === 'High' ? 'terminate' : priority === 'Medium' ? 'extend' : 'pending') + '">' + priority + '</span>';

        const initials = title.split(' ').map(w => w[0]).join('').substring(0, 2).toUpperCase();
        document.getElementById('posAvatar').textContent = initials;

        openModal('positionDetailModal');
    };

    // ===== REQUISITION SUBMIT =====
    window.submitRequisition = function() {
        const form = document.getElementById('requisitionForm');
        if (!form) return;

        const requiredFields = form.querySelectorAll('[required]');
        let valid = true;
        requiredFields.forEach(f => {
            if (!f.value || f.value.trim() === '') {
                f.style.borderColor = 'var(--danger)';
                valid = false;
                f.addEventListener('input', function() { this.style.borderColor = ''; }, { once: true });
            }
        });

        const deptSelect = form.querySelector('.searchable-select');
        if (!deptSelect.dataset.value) {
            deptSelect.querySelector('.ss-control').style.borderColor = 'var(--danger)';
            valid = false;
        }

        if (!valid) {
            alert('Please fill in all required fields.');
            return;
        }

        const skills = [];
        form.querySelectorAll('#skillsTagInput .tag').forEach(t => {
            skills.push(t.textContent.replace(/×/g, '').trim());
        });

        if (skills.length === 0) {
            form.querySelector('#skillsTagInput').style.borderColor = 'var(--danger)';
            alert('Please add at least one required skill.');
            return;
        }

        const submitBtn = form.closest('.modal-requisition').querySelector('.btn-primary');
        submitBtn.disabled = true;
        submitBtn.innerHTML = 'Processing...';

        setTimeout(() => {
            alert('Job requisition created successfully!\n\nIn production, this will:\n- Save to the requisitions table\n- Notify the hiring manager\n- Post to the recruitment pipeline');
            closeModal('createRequisitionModal');
            submitBtn.disabled = false;
            submitBtn.innerHTML = '✓ Create Requisition';
            form.reset();
            form.querySelectorAll('.tag').forEach(t => t.remove());
            form.querySelectorAll('.ss-option.selected').forEach(o => o.classList.remove('selected'));
            form.querySelectorAll('.ss-placeholder').forEach(p => {
                p.textContent = 'Select department';
                p.style.color = '';
            });
            form.querySelectorAll('.searchable-select').forEach(s => delete s.dataset.value);
            requiredFields.forEach(f => f.style.borderColor = '');
        }, 1500);
    };

})();
