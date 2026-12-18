<div class="modal modal-blur fade" id="deleteCertificateModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog modal-sm modal-dialog-centered" role="document">
        <div class="modal-content">
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Yopish"></button>
            <div class="modal-status bg-danger"></div>
            <div class="modal-body text-center py-4">
                <div class="avatar avatar-lg bg-danger-lt text-danger mb-3">
                    <i class="ti ti-trash fs-2"></i>
                </div>
                <h3 class="mb-1">Guvohnomani o'chirish?</h3>
                <p class="text-secondary mb-0">
                    <strong id="deleteCertificateName">{{ $deleteCertificate->full_name ?? '' }}</strong><br>
                    (guvohnoma № <span id="deleteCertificateNumber">{{ $deleteCertificate->certificate_number ?? '' }}</span>)
                    o'chiriladi. Bu amalni qaytarib bo'lmaydi.
                </p>
            </div>
            <div class="modal-footer">
                <div class="w-100">
                    <div class="row">
                        <div class="col">
                            <button type="button" class="btn w-100" data-bs-dismiss="modal">
                                Yo'q, bekor qilish
                            </button>
                        </div>
                        <form id="deleteCertificateForm" method="POST"
                              action="{{ isset($deleteCertificate) && $deleteCertificate ? route('certificates.destroy', $deleteCertificate) : '#' }}"
                              class="col">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100">
                                <i class="ti ti-trash me-1"></i> Ha, o'chirish
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const modal = document.getElementById('deleteCertificateModal');
            if (!modal) {
                return;
            }

            modal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) {
                    return;
                }

                const form = document.getElementById('deleteCertificateForm');
                if (button.dataset.action) {
                    form.action = button.dataset.action;
                }
                if (button.dataset.name) {
                    document.getElementById('deleteCertificateName').textContent = button.dataset.name;
                }
                if (button.dataset.number) {
                    document.getElementById('deleteCertificateNumber').textContent = button.dataset.number;
                }
            });
        });
    </script>
@endpush
