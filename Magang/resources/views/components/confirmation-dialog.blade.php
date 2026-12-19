<dialog
    id="app-confirmation-dialog"
    aria-labelledby="app-confirmation-title"
    aria-describedby="app-confirmation-message"
    class="w-[calc(100%-2rem)] max-w-md rounded-2xl border-0 bg-white p-0 shadow-2xl"
>
    <div class="p-6">
        <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-dishub">
            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.228 9c.549-1.165 1.806-2 3.272-2 1.933 0 3.5 1.343 3.5 3 0 1.4-1.1 2.45-2.6 2.85-.8.21-1.4.86-1.4 1.65v.25m0 3h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
        </div>

        <h2 id="app-confirmation-title" class="mt-4 text-center text-lg font-bold text-gray-900"></h2>
        <p id="app-confirmation-message" class="mt-2 text-center text-sm leading-6 text-gray-600"></p>

        <div class="mt-6 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
            <button
                type="button"
                data-confirm-cancel
                class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-gray-400 focus-visible:ring-offset-2"
            >
                Batal
            </button>
            <button
                type="button"
                data-confirm-accept
                class="inline-flex justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2"
            >
                Lanjutkan
            </button>
        </div>
    </div>
</dialog>

<style>
    #app-confirmation-dialog::backdrop {
        background-color: rgb(15 23 42 / 55%);
        backdrop-filter: blur(2px);
    }
</style>

<script>
    (() => {
        const dialog = document.getElementById('app-confirmation-dialog');
        const title = document.getElementById('app-confirmation-title');
        const message = document.getElementById('app-confirmation-message');
        const cancelButton = dialog.querySelector('[data-confirm-cancel]');
        const acceptButton = dialog.querySelector('[data-confirm-accept]');
        const baseAcceptClasses = 'inline-flex justify-center rounded-lg px-4 py-2.5 text-sm font-semibold text-white transition focus:outline-none focus-visible:ring-2 focus-visible:ring-offset-2';
        const tones = {
            danger: 'bg-red-600 hover:bg-red-700 focus-visible:ring-red-500',
            success: 'bg-emerald-600 hover:bg-emerald-700 focus-visible:ring-emerald-500',
            primary: 'bg-dishub hover:bg-dishub-dark focus-visible:ring-dishub-light',
        };
        let pendingForm = null;
        let pendingSubmitter = null;
        let confirmedForm = null;

        const closeDialog = () => {
            pendingForm = null;
            pendingSubmitter = null;
            dialog.close();
        };

        document.addEventListener('submit', (event) => {
            const form = event.target;

            if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-confirm-message')) {
                return;
            }

            if (form === confirmedForm) {
                confirmedForm = null;
                return;
            }

            event.preventDefault();

            if (dialog.open) {
                return;
            }

            pendingForm = form;
            pendingSubmitter = event.submitter;
            title.textContent = form.dataset.confirmTitle || 'Konfirmasi tindakan';
            message.textContent = form.dataset.confirmMessage;
            acceptButton.textContent = form.dataset.confirmLabel || 'Lanjutkan';
            acceptButton.className = `${baseAcceptClasses} ${tones[form.dataset.confirmTone] || tones.primary}`;
            dialog.showModal();
        });

        cancelButton.addEventListener('click', closeDialog);
        dialog.addEventListener('cancel', () => {
            pendingForm = null;
            pendingSubmitter = null;
        });
        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                closeDialog();
            }
        });
        acceptButton.addEventListener('click', () => {
            const form = pendingForm;
            const submitter = pendingSubmitter;

            closeDialog();

            if (!form || !form.isConnected) {
                return;
            }

            confirmedForm = form;
            if ((submitter instanceof HTMLButtonElement || submitter instanceof HTMLInputElement) && submitter.form === form) {
                form.requestSubmit(submitter);
            } else {
                form.requestSubmit();
            }
            confirmedForm = null;
        });
    })();
</script>