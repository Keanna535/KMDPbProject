import './bootstrap';
import $ from 'jquery';

window.$ = window.jQuery = $;

$(function () {
    const $app = $('#user-account-app');

    if ($app.length === 0) {
        return;
    }

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
            Accept: 'application/json',
        },
    });

    const $panel = $('#user-account-panel');
    const $status = $('#ajax-status');
    const $tableBody = $('#user-account-table-body');
    const $pagination = $('#user-account-pagination');
    const $count = $('#account-count');
    const $countLabel = $('#account-count-label');
    const $search = $('#account-search');
    const $formModal = $('#account-form-modal');
    const $detailModal = $('#account-detail-modal');
    const $imageModal = $('#account-image-modal');
    const $deleteModal = $('#account-delete-modal');
    const indexUrl = $app.data('indexUrl');
    const createUrl = $app.data('createUrl');
    const storeUrl = $app.data('storeUrl');
    const exportPdfUrl = $app.data('exportPdfUrl');
    const exportExcelUrl = $app.data('exportExcelUrl');

    let currentListUrl = buildListUrl($search.val());
    let lastFocusedElement = null;
    let pendingDelete = null;
    let pendingImageUpload = null;

    function showStatus(message, type = 'success') {
        $status
            .removeClass('kmp-alert-success kmp-alert-danger')
            .addClass(type === 'success' ? 'kmp-alert-success' : 'kmp-alert-danger')
            .text(message)
            .show();
    }

    function setButtonLoading($button, loading, loadingText = 'Working...') {
        if ($button.length === 0) {
            return;
        }

        if (loading) {
            $button.data('defaultText', $button.text());
            $button.text(loadingText).prop('disabled', true).addClass('is-loading');
            return;
        }

        $button.text($button.data('defaultText') || $button.text()).prop('disabled', false).removeClass('is-loading');
    }

    function clearErrors() {
        $('#account-modal-fields [data-error-for]').text('');
    }

    function renderErrors(errors) {
        clearErrors();

        $.each(errors || {}, function (field, messages) {
            $(`#account-modal-fields [data-error-for="${field}"]`).text(messages[0] || 'Invalid value.');
        });

        const firstField = Object.keys(errors || {})[0];
        if (firstField) {
            $(`#${firstField}`).trigger('focus');
        }
    }

    function clearImageErrors() {
        $('#account-image-form [data-error-for]').text('');
    }

    function renderImageErrors(errors) {
        clearImageErrors();
        const imageError = errors?.image?.[0] || 'Please choose a valid image.';
        $('#account-image-form [data-error-for="image"]').text(imageError);
        $('#account_image').trigger('focus');
    }

    function openModal($modal) {
        lastFocusedElement = document.activeElement;
        $modal.addClass('is-open').attr('aria-hidden', 'false');
        $('body').addClass('kmp-modal-open');

        window.setTimeout(function () {
            const $focusable = $modal.find('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])').filter(':visible').first();
            $focusable.trigger('focus');
        }, 30);
    }

    function closeModal($modal) {
        $modal.removeClass('is-open').attr('aria-hidden', 'true');

        if ($('.kmp-modal.is-open').length === 0) {
            $('body').removeClass('kmp-modal-open');
        }

        if (lastFocusedElement) {
            $(lastFocusedElement).trigger('focus');
        }
    }

    function closeAllModals() {
        $('.kmp-modal.is-open').each(function () {
            closeModal($(this));
        });
    }

    function buildListUrl(query, sourceUrl = indexUrl) {
        const url = new URL(sourceUrl, window.location.origin);
        const cleanQuery = String(query || '').trim();

        if (cleanQuery) {
            url.searchParams.set('q', cleanQuery);
        } else {
            url.searchParams.delete('q');
        }

        return url.toString();
    }

    function buildExportUrl(baseUrl) {
        const url = new URL(baseUrl, window.location.origin);
        const cleanQuery = String($search.val() || '').trim();

        if (cleanQuery) {
            url.searchParams.set('q', cleanQuery);
        } else {
            url.searchParams.delete('q');
        }

        return url.toString();
    }

    function updateExportLinks() {
        $('#account-export-pdf').attr('href', buildExportUrl(exportPdfUrl));
        $('#account-export-excel').attr('href', buildExportUrl(exportExcelUrl));
    }

    function updateAccountCount(total) {
        const number = Number(total || 0);
        $count.text(number);
        $countLabel.text(number === 1 ? 'account' : 'accounts');
    }

    function refreshAccounts(url = currentListUrl) {
        currentListUrl = url;
        $tableBody.addClass('is-loading');

        return $.ajax({
            url,
            method: 'GET',
            success(response) {
                $tableBody.html(response.rows_html);
                $pagination.html(response.pagination_html);
                updateAccountCount(response.total);
                $search.val(response.query || '');
                updateExportLinks();
            },
            error() {
                showStatus('Unable to refresh accounts.', 'danger');
            },
            complete() {
                $tableBody.removeClass('is-loading');
            },
        });
    }

    function syncLinkField() {
        const role = $('#role').val();

        $('#student-link-field').toggle(role === 'student');
        $('#teacher-link-field').toggle(role === 'teacher');

        if (role === 'student') {
            $('#link_target_id').val($('#student_link_target_id').val());
        } else if (role === 'teacher') {
            $('#link_target_id').val($('#teacher_link_target_id').val());
        } else {
            $('#link_target_id').val('');
        }
    }

    function setModalFields(response, mode) {
        $('#account-modal-fields').html(response.fields_html);
        $panel.attr('data-mode', mode).attr('data-action', response.action_url || storeUrl);
        $('#account_id').val(response.account?.id || '');
        $('#account-submit').text(mode === 'edit' ? 'Update Account' : 'Create Account');
        $('#account-modal-title').text(mode === 'edit' ? 'Edit Account' : 'New Account');
        $('#account-modal-mode').text(mode === 'edit' ? 'Update access' : 'Create access');
        clearErrors();
        syncLinkField();
    }

    function loadCreateModal() {
        const $button = $('#account-new');
        setButtonLoading($button, true, 'Loading...');

        $.ajax({
            url: createUrl,
            method: 'GET',
            success(response) {
                setModalFields(response, 'create');
                openModal($formModal);
            },
            error() {
                showStatus('Unable to load the account form.', 'danger');
            },
            complete() {
                setButtonLoading($button, false);
            },
        });
    }

    function loadEditModal($button) {
        setButtonLoading($button, true, 'Loading...');

        $.ajax({
            url: $button.data('editUrl'),
            method: 'GET',
            success(response) {
                setModalFields(response, 'edit');
                $panel.attr('data-action', response.action_url || $button.data('updateUrl'));
                openModal($formModal);
            },
            error() {
                showStatus('Unable to load account editing.', 'danger');
            },
            complete() {
                setButtonLoading($button, false);
            },
        });
    }

    function buildPayload() {
        return {
            username: String($('#username').val() || '').trim(),
            email: String($('#email').val() || '').trim(),
            password: $('#password').val(),
            role: $('#role').val(),
            is_active: $('#is_active').is(':checked') ? 1 : 0,
            link_target_id: $('#link_target_id').val(),
        };
    }

    function submitAccount() {
        syncLinkField();
        clearErrors();

        const mode = $panel.attr('data-mode');
        const method = mode === 'edit' ? 'PUT' : 'POST';
        const actionUrl = $panel.attr('data-action') || storeUrl;
        const $button = $('#account-submit');

        setButtonLoading($button, true, mode === 'edit' ? 'Updating...' : 'Creating...');

        $.ajax({
            url: actionUrl,
            method,
            data: buildPayload(),
            success(response) {
                closeModal($formModal);
                showStatus(response.message);
                refreshAccounts();
            },
            error(xhr) {
                if (xhr.status === 422) {
                    renderErrors(xhr.responseJSON?.errors || {});
                    showStatus(xhr.responseJSON?.message || 'Validation failed.', 'danger');
                    return;
                }

                showStatus('Request failed. Please try again.', 'danger');
            },
            complete() {
                setButtonLoading($button, false);
            },
        });
    }

    function loadDetailModal($button) {
        setButtonLoading($button, true, 'Loading...');

        $.ajax({
            url: $button.data('url'),
            method: 'GET',
            success(response) {
                $('#account-detail-body').html(response.html);
                openModal($detailModal);
            },
            error() {
                showStatus('Unable to load account details.', 'danger');
            },
            complete() {
                setButtonLoading($button, false);
            },
        });
    }

    function openDeleteModal($button) {
        pendingDelete = {
            id: $button.data('id'),
            url: $button.data('url'),
            name: $button.data('name') || 'this account',
        };

        $('#account-delete-name').text(pendingDelete.name);
        openModal($deleteModal);
    }

    function openImageModal($button) {
        pendingImageUpload = {
            url: $button.data('url'),
            name: $button.data('name') || 'this account',
        };

        $('#account-image-name').text(pendingImageUpload.name);
        $('#account_image').val('');
        clearImageErrors();
        openModal($imageModal);
    }

    function submitAccountImage(event) {
        event.preventDefault();

        if (! pendingImageUpload) {
            return;
        }

        clearImageErrors();

        const fileInput = document.getElementById('account_image');
        const formData = new FormData();
        const $button = $('#account-image-submit');

        if (! fileInput.files.length) {
            renderImageErrors({ image: ['Please choose an image to upload.'] });
            return;
        }

        formData.append('image', fileInput.files[0]);
        setButtonLoading($button, true, 'Uploading...');

        $.ajax({
            url: pendingImageUpload.url,
            method: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success(response) {
                closeModal($imageModal);
                pendingImageUpload = null;
                showStatus(response.message);
                refreshAccounts();
            },
            error(xhr) {
                if (xhr.status === 422) {
                    renderImageErrors(xhr.responseJSON?.errors || {});
                    showStatus(xhr.responseJSON?.message || 'Image upload failed.', 'danger');
                    return;
                }

                showStatus('Unable to upload image.', 'danger');
            },
            complete() {
                setButtonLoading($button, false);
            },
        });
    }

    function deleteAccount() {
        if (! pendingDelete) {
            return;
        }

        const $button = $('#account-delete-confirm');
        setButtonLoading($button, true, 'Deleting...');

        $.ajax({
            url: pendingDelete.url,
            method: 'DELETE',
            success(response) {
                closeModal($deleteModal);
                pendingDelete = null;
                showStatus(response.message);
                refreshAccounts();
            },
            error() {
                showStatus('Unable to delete account.', 'danger');
            },
            complete() {
                setButtonLoading($button, false);
            },
        });
    }

    $('#account-new').on('click', loadCreateModal);
    $('#account-submit').on('click', submitAccount);
    $('#account-delete-confirm').on('click', deleteAccount);
    $('#account-image-form').on('submit', submitAccountImage);
    $('#account-export-pdf, #account-export-excel').on('click', function () {
        $(this).attr('href', buildExportUrl($(this).attr('id') === 'account-export-pdf' ? exportPdfUrl : exportExcelUrl));
    });

    $('#account-search-submit').on('click', function () {
        currentListUrl = buildListUrl($search.val());
        refreshAccounts(currentListUrl);
    });

    $('#account-search-clear').on('click', function () {
        $search.val('');
        currentListUrl = buildListUrl('');
        refreshAccounts(currentListUrl);
    });

    $search.on('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            currentListUrl = buildListUrl($search.val());
            refreshAccounts(currentListUrl);
        }
    });
    $search.on('input', updateExportLinks);

    $(document).on('change', '#role, .link-target-select', syncLinkField);
    $(document).on('click', '.js-account-edit', function () {
        loadEditModal($(this));
    });
    $(document).on('click', '.js-account-view', function () {
        loadDetailModal($(this));
    });
    $(document).on('click', '.js-account-image', function () {
        openImageModal($(this));
    });
    $(document).on('click', '.js-account-delete', function () {
        openDeleteModal($(this));
    });
    $(document).on('click', '#user-account-pagination a', function (event) {
        event.preventDefault();
        currentListUrl = buildListUrl($search.val(), $(this).attr('href'));
        refreshAccounts(currentListUrl);
    });
    $(document).on('click', '[data-modal-close]', function () {
        closeModal($(this).closest('.kmp-modal'));
    });
    $(document).on('keydown', function (event) {
        if (event.key === 'Escape') {
            closeAllModals();
        }
    });

    syncLinkField();
    updateExportLinks();
});
