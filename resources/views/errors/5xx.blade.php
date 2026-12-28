@php([$title, $lead] = $exception->getStatusCode() === 503
    ? ['We’ll be right back', 'The website is being updated. Please try again in a few minutes.']
    : ['Something went wrong', 'The problem is on our side, not yours. Please try again in a few minutes.'])
@include('errors.page', ['canRetry' => true])
