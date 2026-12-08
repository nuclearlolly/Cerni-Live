@extends('home.layout')

@section('home-title')
    @if ($isClaim)
        Claim Draft
    @else
        Submission Draft
    @endif
@endsection

@section('home-content')
    @if ($isClaim)
        {!! breadcrumbs(['Claims' => 'claims', 'Claim Draft' => 'claims/drafts']) !!}
    @else
        {!! breadcrumbs(['Prompt Submissions' => 'submissions', 'Submission Draft' => 'submissions/drafts']) !!}
    @endif

    <h1>
        @if ($isClaim)
            <img class="img-fluid" style="max-width:40px;"
                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
            Claim Draft
        @else
            <img class="img-fluid" style="max-width:40px;"
                src="https://images-wixmp-ed30a86b8c4ca887773594c2.wixmp.com/f/9a7ad07f-4b02-4a9f-baec-6981cebc1ebb/dmcfyt3-7e6acf13-c5e0-4137-bd8f-12aa50f66720.png?token=eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzI1NiJ9.eyJzdWIiOiJ1cm46YXBwOjdlMGQxODg5ODIyNjQzNzNhNWYwZDQxNWVhMGQyNmUwIiwiaXNzIjoidXJuOmFwcDo3ZTBkMTg4OTgyMjY0MzczYTVmMGQ0MTVlYTBkMjZlMCIsIm9iaiI6W1t7InBhdGgiOiIvZi85YTdhZDA3Zi00YjAyLTRhOWYtYmFlYy02OTgxY2ViYzFlYmIvZG1jZnl0My03ZTZhY2YxMy1jNWUwLTQxMzctYmQ4Zi0xMmFhNTBmNjY3MjAucG5nIn1dXSwiYXVkIjpbInVybjpzZXJ2aWNlOmZpbGUuZG93bmxvYWQiXX0.zwCl8iF9cmmIuAmgogAypPwWcFPq9oqjlwuezKNL7ZA">
            Submission Draft
        @endif
    </h1>

    @if ($closed)
        <div class="alert alert-danger">
            The {{ $isClaim ? 'claim' : 'submission' }} queue is currently closed. You cannot edit {{ $isClaim ? 'claim' : 'submission' }} drafts at this time.
        </div>
    @else
        @include('home._submission_form', ['submission' => $submission, 'userGallerySubmissions' => $userGallerySubmissions])

        <div class="modal fade" id="confirmationModal" tabindex="-1" role="dialog">
            <div class="modal-dialog" role="document">

                <div class="modal-content hide" id="confirmContent">
                    <div class="modal-header">
                        <span class="modal-title h5 mb-0">Confirm {{ $isClaim ? 'Claim' : 'Submission' }}</span>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p>
                            This will submit the form and put it into the {{ $isClaim ? 'claims' : 'prompt' }} approval queue.
                            You will not be able to edit the contents after the {{ $isClaim ? 'claim' : 'submission' }} has been made.
                            If you aren't certain that you are ready, consider saving as a draft instead.
                            Click the Confirm button to complete the {{ $isClaim ? 'claim' : 'submission' }}.
                        </p>
                        @if (!$isClaim)
                            <div id="requirementsWarning">
                                @if (count(getLimits($submission->prompt)))
                                    @include('home._prompt_requirements', ['prompt' => $submission->prompt])
                                @endif
                            </div>
                        @endif
                        <div class="text-right">
                            <a href="#" id="confirmSubmit" class="btn btn-primary">Confirm</a>
                        </div>
                    </div>
                </div>

                <div class="modal-content hide" id="draftContent">
                    <div class="modal-header">
                        <span class="modal-title h5 mb-0">Save Draft</span>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p>
                            This will edit the existing {{ $submission->prompt_id ? 'submission' : 'claim' }} draft.
                            Items and other attachments will be held, similar to in design update drafts.
                        </p>
                        <div class="text-right">
                            <a href="#" id="draftSubmit" class="btn btn-success">Save Draft</a>
                        </div>
                    </div>
                </div>

                <div class="modal-content hide" id="cancelContent">
                    <div class="modal-header">
                        <span class="modal-title h5 mb-0">Delete Draft</span>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <p>
                            This will cancel the {{ $submission->prompt_id ? 'submission' : 'claim' }} draft and return any attachments to your inventories.
                        </p>
                        <div class="text-right">
                            <a href="#" id="cancelSubmit" class="btn btn-danger">Delete Draft</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    @endif
@endsection

@section('scripts')
    @parent
    @if (!$closed)
        @if ($isClaim)
            @include('js._loot_js', ['showLootTables' => false, 'showRaffles' => true])
        @else
            @include('js._loot_js', ['showLootTables' => false, 'showRaffles' => false])
        @endif
        @include('js._character_select_js')
        @include('widgets._inventory_select_js')
        @include('widgets._bank_select_row', ['owners' => [Auth::user()]])
        @include('widgets._bank_select_js', [])

        <script>
            $(document).ready(function() {
                var $confirmationModal = $('#confirmationModal');
                var $submissionForm = $('#submissionForm');

                var $confirmButton = $('#confirmButton');
                var $confirmContent = $('#confirmContent');
                var $confirmSubmit = $('#confirmSubmit');

                var $draftButton = $('#draftButton');
                var $draftContent = $('#draftContent');
                var $draftSubmit = $('#draftSubmit');

                var $cancelButton = $('#cancelButton');
                var $cancelContent = $('#cancelContent');
                var $cancelSubmit = $('#cancelSubmit');


                @if (!$isClaim)
                    var $prompt = $('#prompt');
                    var $promptDetails = $('#promptDetails');
                    var $requirementsWarning = $('#requirementsWarning');
                    var $rewards = $('#rewards');
                    var $gallery = $('#gallery_submission_id');
                    var $galleryPreview = $('#gallery-preview');

                    $prompt.selectize();
                    $prompt.on('change', function(e) {
                        $promptDetails.load('{{ url('submissions/new/prompt') }}/' + $(this).val());
                        $requirementsWarning.html('');
                        $requirementsWarning.load('{{ url('submissions/new/prompt') }}/' + $(this).val() + '/requirements');

                        $('#characters .character-prompt-count').each(function(index, element) {
                            var characterSlug = $(this).closest('.submission-character').find('.character-code').val();
                            $(this).load('{{ url('submissions/counts/character') }}/' + $prompt.val() + '/' + characterSlug);
                        });
                    });

                    if ($gallery.val() != '') {
                        $galleryVal = $gallery.val() ?? null;
                        $galleryPreview.load('{{ url('submissions/new/gallery/') }}/' + $galleryVal);
                    }

                    $gallery.selectize();
                    $gallery.on('change', function(e) {
                        if ($(this).val() != '') {
                            $galleryPreview.load('{{ url('submissions/new/gallery/') }}/' + $(this).val());
                        } else {
                            $galleryPreview.load('{{ url('submissions/new/gallery/') }}/' + 0);
                        }
                    });
                @endif

                $confirmButton.on('click', function(e) {
                    e.preventDefault();
                    $confirmContent.removeClass('hide');
                    $draftContent.addClass('hide');
                    $cancelContent.addClass('hide');
                    $confirmationModal.modal('show');
                });

                $confirmSubmit.on('click', function(e) {
                    e.preventDefault();
                    let $confirm = $('#requirementsWarning').find('#confirm').length ? $('#requirementsWarning').find('#confirm').is(':checked') : true;
                    if ("{{ !$isClaim }}" && !$confirm) {
                        alert('You must confirm that you understand that you will not be able to edit this submission after it has been made.');
                        return;
                    }
                    $submissionForm.attr('action', '{{ url()->current() }}/submit');
                    $submissionForm.submit();
                });

                $draftButton.on('click', function(e) {
                    e.preventDefault();
                    $draftContent.removeClass('hide');
                    $confirmContent.addClass('hide');
                    $cancelContent.addClass('hide');
                    $confirmationModal.modal('show');
                });

                $draftSubmit.on('click', function(e) {
                    e.preventDefault();
                    $submissionForm.attr('action', '{{ url()->current() }}');
                    $submissionForm.submit();
                });

                $cancelButton.on('click', function(e) {
                    e.preventDefault();
                    $cancelContent.removeClass('hide');
                    $confirmContent.addClass('hide');
                    $draftContent.addClass('hide');
                    $confirmationModal.modal('show');
                });

                $cancelSubmit.on('click', function(e) {
                    e.preventDefault();
                    $submissionForm.attr('action', '{{ url()->current() }}/delete');
                    $submissionForm.submit();
                });

                $('.add-calc').on('click', function(e) {
                    e.preventDefault();
                    var clone = $('#copy-calc').clone();
                    clone.removeClass('hide');
                    var input = clone.find('[name*=criterion]');
                    var count = $('.criterion-select').length;
                    input.attr('name', input.attr('name').replace('#', count))
                    clone.find('.criterion-select').on('change', loadForm);
                    clone.find('.delete-calc').on('click', deleteCriterion);
                    clone.removeAttr('id');
                    $('#criteria').append(clone);
                });

                $('.delete-calc').on('click', deleteCriterion);

                function deleteCriterion(e) {
                    e.preventDefault();
                    var toDelete = $(this).closest('.card');
                    toDelete.remove();
                }

                function loadForm(e) {
                    var id = $(this).val();
                    var $prompt = $('#prompt');
                    var promptId = $prompt.val();
                    var formId = $(this).attr('name').split('[')[1].replace(']', '');

                    if (id) {
                        var form = $(this).closest('.card').find('.form');
                        form.load("{{ url('criteria/prompt') }}/" + id + "/" + promptId + "/" + formId, (response, status, xhr) => {
                            if (status == "error") {
                                var msg = "Error: ";
                                console.error(msg + xhr.status + " " + xhr.statusText);
                            } else {
                                form.find('[data-toggle=tooltip]').tooltip({
                                    html: true
                                });
                                form.find('[data-toggle=toggle]').bootstrapToggle();
                            }
                        });
                    }
                }

                $('.criterion-select').on('change', loadForm);
            });
        </script>
    @endif
@endsection
