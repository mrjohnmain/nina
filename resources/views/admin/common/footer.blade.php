<footer class="sticky-footer bg-white">

    <div class="container my-auto">

        <div class="copyright text-center my-auto">
            <span>NINA: InterNet Architecture &copy; {{ now()->format('Y') }} {!! link_to('https://www.firsthouseontheleft.com', 'First House on the Left', ['title' => 'First House on the Left', 'target' => '_BLANK']) !!}</span>
        </div>

    </div>

</footer>

<div class="modal fade remote-modal" id="remote-modal" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="2">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

<div class="modal secondary fade remote-modal" id="remote-modal-2" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="3">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

<div class="modal tertiary fade remote-modal" id="remote-modal-3" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="4">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

<div class="modal fade remote-modal remote-modal-wide" id="remote-modal-wide" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="3">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

@include('nina::common.login')