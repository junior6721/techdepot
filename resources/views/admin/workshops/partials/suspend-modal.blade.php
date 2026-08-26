<div id="suspendModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
        <div class="fixed inset-0 transition-opacity bg-gray-500/75" onclick="document.getElementById('suspendModal').classList.add('hidden')"></div>
        <span class="hidden sm:inline-block sm:align-middle sm:h-screen">&#8203;</span>
        <div class="inline-block w-full max-w-md p-6 my-8 overflow-hidden text-left align-bottom transition-all transform bg-white rounded-lg shadow-xl sm:align-middle">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-900">Suspendre l'atelier</h3>
                <button type="button" onclick="document.getElementById('suspendModal').classList.add('hidden')" class="text-gray-400 hover:text-gray-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <form method="POST" action="{{ route('admin.workshops.suspend', $workshop) }}">
                @csrf
                <div class="mb-4">
                    <p class="text-sm text-gray-600 mb-3">
                        Êtes-vous sûr de vouloir suspendre l'atelier <strong>{{ $workshop->name }}</strong> ?
                        Il ne pourra plus se connecter ni effectuer d'actions.
                    </p>
                    <label for="suspend_reason" class="block text-sm font-medium text-gray-700 mb-1">Raison de la suspension <span class="text-red-500">*</span></label>
                    <textarea name="reason" id="suspend_reason" rows="3" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-red-500 focus:border-red-500"
                              placeholder="Indiquez la raison de la suspension..."></textarea>
                </div>
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="document.getElementById('suspendModal').classList.add('hidden')" class="btn-secondary">
                        Annuler
                    </button>
                    <button type="submit" class="btn-danger">
                        <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"/></svg>
                        Suspendre
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
