@php([$title, $lead, $canRetry] = match ($exception->getStatusCode()) {
    401, 403 => ['You can’t open this page', request()->is('admin', 'admin/*') ? 'Your account doesn’t have access to this part of the panel. If you need it, ask a super admin.' : 'This page isn’t open to visitors.', false],
    404 => ['This isn’t here any more', 'It may have been deleted, or the address may be wrong. Go back to the dashboard and open it from the menu.', false],
    413 => ['Those files are too large', 'Nothing was saved. Go back, choose smaller files or fewer at a time, and try again.', false],
    419 => ['This page was open too long', 'For your safety it has expired. Go back, reload the page and try again.', false],
    429 => ['Too many tries', 'Please wait a minute, then try again.', true],
    default => ['This page can’t be opened', 'The address or the request isn’t right. Please start again from the links below.', false],
})
@include('errors.page')
