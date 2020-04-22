<footer class="page-footer font-small">
      <div class="footer-copyright text-center">&copy; {{ now()->format('Y') }} John Main</div>
</footer>


<div class="modal fade remote-modal" id="remote-modal" role="dialog" aria-labelledby="generic-label" aria-hidden="true" data-target-index="2">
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