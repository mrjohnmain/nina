@extends('nina::layouts.admin')

@section('content')
    <div class="row">
        <div class="col-12">
            @if($statusError)
                <div class="alert alert-danger" role="alert">
                    <strong>Unable to read the installed Nina version.</strong>
                    {{ $statusError }}
                </div>
            @elseif($status)
                @if(!empty($status['local_changes']))
                    <div class="alert alert-warning" role="alert">
                        <strong>Local changes detected in the installed Nina package.</strong>
                        These changes will be discarded automatically when you upgrade Nina. The rest of the site and its Git checkout will not be changed.
                    </div>
                @elseif(!empty($status['local_changes_error']))
                    <div class="alert alert-warning" role="alert">
                        <strong>Unable to check for local changes in the installed Nina package.</strong>
                        {{ $status['local_changes_error'] }}
                        The updater will check again before starting an upgrade.
                    </div>
                @endif

                @if($status['remote_error'])
                    <div class="alert alert-danger" role="alert">
                        <strong>Unable to retrieve available tags:</strong> {{ $status['remote_error'] }}
                        <div class="small mt-1">Check that Git is installed and that the web server user can access the Nina Bitbucket repository.</div>
                    </div>
                @elseif($status['newer_available'])
                    <div class="alert alert-warning" role="alert">
                        <strong>A newer Nina release is available.</strong>
                        The latest release is <strong>{{ $status['latest_tag'] }}</strong>
                        @if($status['latest_tag_date_formatted'])
                            (committed {{ $status['latest_tag_date_formatted'] }}).
                        @else
                            .
                        @endif
                    </div>
                @elseif(!$status['remote_error'] && !$status['latest_tag'])
                    <div class="alert alert-info" role="alert">
                        No Composer-compatible release tags were found. The installed version is shown below, but an upgrade cannot be offered.
                    </div>
                @elseif($status['newer_available'] === null && $status['is_branch'] && $status['latest_tag'])
                    <div class="alert alert-info" role="alert">
                        The latest release tag is {{ $status['latest_tag'] }}, but its commit date could not be compared with the installed branch.
                    </div>
                @else
                    <div class="alert alert-success" role="alert">
                        Nina is up to date with the latest tagged release.
                    </div>
                @endif

                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="h5 mb-0">Installed version</h2>
                    </div>
                    <div class="card-body">
                        <dl class="row mb-0">
                            <dt class="col-sm-3">Currently installed</dt>
                            <dd class="col-sm-9">{{ $status['current_label'] }}</dd>

                            <dt class="col-sm-3">Last commit</dt>
                            <dd class="col-sm-9">
                                {{ $status['committed_at_formatted'] ?? 'Date unavailable' }}
                                @if($status['commit_short'])
                                    <span class="text-muted">({{ $status['commit_short'] }})</span>
                                @endif
                            </dd>

                            <dt class="col-sm-3">Latest release tag</dt>
                            <dd class="col-sm-9">{{ $status['latest_tag'] ?? 'No compatible release tags found' }}</dd>
                        </dl>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="h5 mb-0">Upgrade Nina</h2>
                    </div>
                    <form action="{{ route('admin.version.do-release') }}" method="POST" class="ajax-form version-release">
                        @csrf
                        <div class="card-body">
                            <div class="alert alert-info version-release-progress d-none" role="status" aria-live="polite">
                                <span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>
                                Nina is being upgraded. This may take several minutes; please keep this page open.
                            </div>
                            <p class="mb-3">
                                Select a tagged release. The site's Composer requirement and lockfile will be updated,
                                then database migrations and the site's compile script will run.
                            </p>

                            <label for="nina-release-tag" class="form-label">Available releases</label>
                            <select name="tag" id="nina-release-tag" class="form-select" required {{ empty($status['tags']) || $status['remote_error'] ? 'disabled' : '' }}>
                                <option value="">Select a release...</option>
                                @foreach($status['tags'] as $tag)
                                    <option value="{{ $tag['name'] }}" @selected($tag['name'] === $status['latest_tag']) @disabled(!$tag['composer_compatible'])>
                                        {{ $tag['name'] }}{{ $tag['composer_compatible'] ? '' : ' (not a Composer semantic version)' }}
                                    </option>
                                @endforeach
                            </select>
                            <div class="form-text">
                                The currently installed branch is not changed in place. Selecting a release switches the Composer dependency to that exact tag.
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary" onclick="return window.confirm('This will update the Nina package, run database migrations and rebuild the site assets. Continue?')" {{ empty($status['tags']) || $status['remote_error'] ? 'disabled' : '' }}>
                                Upgrade Nina
                            </button>
                        </div>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection

@section('sidebar-content')
    Check the installed Nina branch or release, compare it with available tags, and upgrade the platform package.
@endsection
