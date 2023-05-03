<footer class="sticky-footer bg-white">

    <div class="container my-auto">

        <div class="copyright text-center my-auto">
            <span>NINA: InterNet Architecture &copy; {{ now()->format('Y') }} {!! link_to('https://www.firsthouseontheleft.com', 'First House on the Left', ['title' => 'First House on the Left', 'target' => '_BLANK']) !!}</span>
        </div>

    </div>

</footer>

<div class="modal fade remote-modal remote-modal-1" id="remote-modal-1" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="2">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

<div class="modal secondary fade remote-modal remote-modal-2" id="remote-modal-2" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="3">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

<div class="modal tertiary fade remote-modal remote-modal-3" id="remote-modal-3" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="4">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

<div class="modal fade remote-modal remote-modal-wide remote-modal-wide-1" id="remote-modal-wide-1" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="3">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

<div class="modal secondary fade remote-modal remote-modal-wide remote-modal-wide-2" id="remote-modal-wide-2" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="3">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

<div class="modal tertiary fade remote-modal remote-modal-wide remote-modal-wide-3" id="remote-modal-wide-3" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="4">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            
        </div>
    </div>
</div>

@include('nina::common.login')