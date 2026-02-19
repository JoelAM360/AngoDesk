<div class="modal fade" style="margin-top: -30px;" id="popupModal" tabindex="-1" aria-labelledby="popupModalLabel"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <img src="{{asset('img/bonus.jpg')}}" alt="" width="100%" height="100%">
            </div>
            <div class="modal-footer">
                <div class="form-check me-5">
                    <input class="form-check-input" type="checkbox" id="dontShowAgain">
                    <label class="form-check-label" for="dontShowAgain">
                        Não ver novamente
                    </label>
                </div>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <a href="{{ route('suggestion.index')}}" class="btn btn-info">Prosseguir</a>
            </div>
        </div>
    </div>
</div>