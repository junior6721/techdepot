@extends('layouts.app')
@section('content')
<div class="space-y-6" x-data="repairPage()">

    <div class="flex items-center justify-between">
        <div class="flex items-center gap-4">
            <a href="{{ route('repairs.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
            </a>
            <div>
                <div class="flex items-center gap-3">
                    <h1 class="text-2xl font-bold text-gray-900">Réparation {{ $repair->deposit->depot_number }}</h1>
                    @php
                        $statusColors = [
                            'assigned' => 'bg-gray-100 text-gray-700',
                            'diagnostic' => 'bg-yellow-100 text-yellow-700',
                            'in_progress' => 'bg-blue-100 text-blue-700',
                            'waiting_part' => 'bg-orange-100 text-orange-700',
                            'quality_check' => 'bg-purple-100 text-purple-700',
                            'completed' => 'bg-green-100 text-green-700',
                            'ready' => 'bg-indigo-100 text-indigo-700',
                        ];
                        $status = $repair->status;
                    @endphp
                    <span class="inline-flex px-2.5 py-1 rounded-full text-xs font-semibold {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                        {{ str_replace('_', ' ', ucfirst($status)) }}
                    </span>
                </div>
                <p class="text-sm text-gray-500">Détails de la réparation</p>
            </div>
        </div>
    </div>

    @if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg text-sm">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 space-y-6">

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Informations</h2>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Client</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $repair->deposit->client->name ?? '—' }}</p>
                        <p class="text-xs text-gray-500">{{ $repair->deposit->client->phone ?? '' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Appareil</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $repair->deposit->device->brand ?? '' }} {{ $repair->deposit->device->model ?? '' }}</p>
                        <p class="text-xs text-gray-500">{{ $repair->deposit->device->type ?? '' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Dépôt lié</label>
                        <a href="{{ route('deposits.show', $repair->deposit) }}" class="mt-1 text-sm text-blue-600 hover:underline">
                            {{ $repair->deposit->depot_number }}
                        </a>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Technicien</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $repair->technician->name ?? '—' }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Date de dépôt</label>
                        <p class="mt-1 text-sm text-gray-900">{{ $repair->deposit->created_at->format('d/m/Y H:i') }}</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 uppercase tracking-wide">Coût final</label>
                        <p class="mt-1 text-sm font-semibold text-gray-900">{{ number_format($repair->deposit->final_cost ?? $repair->deposit->estimated_cost ?? 0, 0, ',', ' ') }} FCFA</p>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Problème déclaré</h2>
                <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $repair->deposit->probleme_declare ?? 'Aucune description' }}</p>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Notes techniques</h2>
                @if($repair->technicalNotes && count($repair->technicalNotes) > 0)
                <div class="space-y-3">
                    @foreach($repair->technicalNotes as $note)
                    <div class="bg-gray-50 rounded-xl p-4">
                        <div class="flex items-center justify-between mb-2">
                            <span class="text-xs font-medium text-gray-500">{{ $note->technician->name ?? 'Système' }}</span>
                            <span class="text-xs text-gray-400">{{ $note->created_at->format('d/m/Y H:i') }}</span>
                        </div>
                        <p class="text-sm text-gray-700">{{ $note->content }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-400">Aucune note technique pour le moment.</p>
                @endif
            </div>

            {{-- SECTION SIGNATURE (visible si completed/ready) --}}
            @if(in_array($repair->status, ['completed', 'ready', 'restitution_en_cours', 'restitue']))
            <div class="card p-6 border-2 border-teal-200">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Livraison & Signature</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                    <label class="flex items-center gap-3 p-3 rounded-lg border cursor-pointer transition-colors border-gray-200 hover:bg-gray-50" :style="visualOk ? 'background-color: #d6e0f1; border-color: #1e3a8a;' : ''">
                        <input type="checkbox" x-model="visualOk" class="w-5 h-5 rounded">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Inspection visuelle</p>
                            <p class="text-xs text-gray-500">État physique conforme</p>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-lg border cursor-pointer transition-colors border-gray-200 hover:bg-gray-50" :style="funcOk ? 'background-color: #d6e0f1; border-color: #1e3a8a;' : ''">
                        <input type="checkbox" x-model="funcOk" class="w-5 h-5 rounded">
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Vérification fonctionnelle</p>
                            <p class="text-xs text-gray-500">Toutes les fonctions OK</p>
                        </div>
                    </label>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Signature du client</label>
                    <div class="relative border rounded-lg overflow-hidden">
                        <canvas id="signatureCanvas" width="600" height="200"
                            class="w-full cursor-crosshair touch-none"
                            @mousedown="startDraw($event)"
                            @mousemove="draw($event)"
                            @mouseup="endDraw()"
                            @mouseleave="endDraw()"
                            @touchstart.prevent="startDrawTouch($event)"
                            @touchmove.prevent="drawTouch($event)"
                            @touchend.prevent="endDraw()">
                        </canvas>
                        <div x-show="!hasSigned" class="absolute inset-0 flex items-center justify-center pointer-events-none">
                            <p class="text-gray-300">Signez ici</p>
                        </div>
                    </div>
                    <div class="flex items-center justify-between mt-2">
                        <button type="button" @click="clearSignature()" class="text-sm text-gray-500 hover:text-gray-700">Effacer</button>
                        <div x-show="hasSigned" class="flex items-center gap-1 text-sm text-green-600">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            Signature capturée
                        </div>
                    </div>
                </div>

                <form action="{{ route('tech.restitution.save', $repair->deposit) }}" method="POST" x-ref="deliveryForm">
                    @csrf
                    <input type="hidden" name="signature_data" x-model="signatureData">
                    <input type="hidden" name="visual_check" :value="visualOk ? '1' : '0'">
                    <input type="hidden" name="functionality_check" :value="funcOk ? '1' : '0'">
                    <button type="submit" @click.prevent="submitDelivery()"
                        :disabled="!hasSigned || !visualOk || !funcOk"
                        class="w-full px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors"
                        :style="(!hasSigned || !visualOk || !funcOk) ? 'background-color: #d1d5db; color: #9ca3af; cursor: not-allowed;' : 'background-color: #0d9488; color: white;'">
                        Valider la restitution
                    </button>
                </form>
            </div>
            @endif

            {{-- SECTION PHOTOS APPAREIL --}}
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Photos de l'appareil</h2>
                @php
                    $devicePhotos = $repair->deposit->photos ?? collect();
                @endphp
                @if($devicePhotos->count() > 0)
                <div class="grid grid-cols-3 sm:grid-cols-4 gap-3 mb-4">
                    @foreach($devicePhotos as $photo)
                    <div class="aspect-square rounded-lg overflow-hidden bg-gray-100 relative">
                        <img src="{{ Storage::url($photo->file_path) }}" alt="{{ $photo->caption ?? 'Photo' }}" class="w-full h-full object-cover">
                        <div class="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-xs px-2 py-1 truncate">{{ ucfirst($photo->type) }}</div>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-sm text-gray-400 mb-4">Aucune photo pour le moment.</p>
                @endif

                <form action="{{ route('tech.photos.upload', $repair) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Type</label>
                            <select name="type" class="w-full rounded-lg border-gray-300 text-sm">
                                <option value="reception">Réception</option>
                                <option value="diagnostic">Diagnostic</option>
                                <option value="reparation">Réparation</option>
                                <option value="restitution">Restitution</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Légende</label>
                            <input type="text" name="caption" placeholder="Description..." class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-medium text-gray-500 uppercase mb-1">Photo</label>
                            <input type="file" name="photo" accept="image/*" required class="w-full rounded-lg border-gray-300 text-sm">
                        </div>
                    </div>
                    <div class="flex justify-end mt-3">
                        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 text-sm font-medium">Ajouter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="space-y-6">
            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Progression</h2>
                @php
                    $stepOrder = ['assigned', 'diagnostic', 'in_progress', 'waiting_part', 'quality_check', 'completed', 'ready'];
                    $stepLabels = ['assigned' => 'Assigné', 'diagnostic' => 'Diagnostic', 'in_progress' => 'En cours', 'waiting_part' => 'En attente', 'quality_check' => 'Contrôle', 'completed' => 'Réparé', 'ready' => 'Prêt'];
                    $currentIndex = array_search($repair->status, $stepOrder);
                @endphp
                <div class="space-y-3">
                    @foreach($stepOrder as $index => $step)
                    @php
                        $isCompleted = $currentIndex !== false && $index < $currentIndex;
                        $isCurrent = $index === $currentIndex;
                    @endphp
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-semibold
                            {{ $isCompleted ? 'bg-green-100 text-green-600' : ($isCurrent ? 'bg-blue-100 text-blue-600 ring-2 ring-blue-200' : 'bg-gray-100 text-gray-400') }}">
                            @if($isCompleted)
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                            @else
                                {{ $index + 1 }}
                            @endif
                        </div>
                        <span class="text-sm {{ $isCompleted ? 'text-green-600' : ($isCurrent ? 'text-blue-600 font-medium' : 'text-gray-400') }}">
                            {{ $stepLabels[$step] }}
                        </span>
                    </div>
                    @if(!$loop->last)
                    <div class="ml-4 border-l-2 {{ $isCompleted ? 'border-green-200' : 'border-gray-200' }} h-4"></div>
                    @endif
                    @endforeach
                </div>
            </div>

            <div class="card p-6">
                <h2 class="text-lg font-semibold text-gray-900 mb-4">Actions</h2>
                <div class="space-y-2">
                    <a href="{{ route('repairs.edit', $repair) }}" class="block w-full text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-medium">
                        Modifier
                    </a>
                    @php
                        $nextStatuses = [
                            'assigned' => ['diagnostic'],
                            'diagnostic' => ['in_progress', 'waiting_part'],
                            'waiting_part' => ['in_progress'],
                            'in_progress' => ['quality_check', 'completed'],
                            'quality_check' => ['completed'],
                            'completed' => ['ready'],
                            'ready' => [],
                        ];
                        $nextLabels = [
                            'diagnostic' => 'Diagnostic',
                            'in_progress' => 'En cours',
                            'waiting_part' => 'En attente de pièce',
                            'quality_check' => 'Contrôle qualité',
                            'completed' => 'Terminé',
                            'ready' => 'Prêt',
                        ];
                        $next = $nextStatuses[$repair->status] ?? [];
                    @endphp
                    @if(count($next) > 0)
                    <form action="{{ route('repairs.status', $repair) }}" method="POST">
                        @csrf
                        <label class="block text-xs font-medium text-gray-500 mb-1">Changer le statut</label>
                        <select name="status" required class="w-full rounded-lg border-gray-300 text-sm mb-2">
                            @foreach($next as $s)
                            <option value="{{ $s }}">{{ $nextLabels[$s] ?? $s }}</option>
                            @endforeach
                        </select>
                        <button type="submit" class="w-full px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors text-sm font-medium">
                            Mettre à jour le statut
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function repairPage() {
    return {
        canvas: null,
        ctx: null,
        drawing: false,
        hasSigned: false,
        signatureData: '',
        visualOk: false,
        funcOk: false,

        init() {
            this.$nextTick(() => {
                this.canvas = document.getElementById('signatureCanvas');
                if (this.canvas) {
                    this.ctx = this.canvas.getContext('2d');
                    this.ctx.strokeStyle = '#1e3a8a';
                    this.ctx.lineWidth = 2;
                    this.ctx.lineCap = 'round';
                }
            });
        },

        getPos(e) {
            const rect = this.canvas.getBoundingClientRect();
            return {
                x: (e.clientX - rect.left) * (this.canvas.width / rect.width),
                y: (e.clientY - rect.top) * (this.canvas.height / rect.height)
            };
        },

        startDraw(e) {
            this.drawing = true;
            const pos = this.getPos(e);
            this.ctx.beginPath();
            this.ctx.moveTo(pos.x, pos.y);
        },

        draw(e) {
            if (!this.drawing) return;
            const pos = this.getPos(e);
            this.ctx.lineTo(pos.x, pos.y);
            this.ctx.stroke();
            this.hasSigned = true;
        },

        endDraw() { this.drawing = false; },

        startDrawTouch(e) {
            const t = e.touches[0];
            this.startDraw({ clientX: t.clientX, clientY: t.clientY });
        },

        drawTouch(e) {
            const t = e.touches[0];
            this.draw({ clientX: t.clientX, clientY: t.clientY });
        },

        clearSignature() {
            this.ctx.clearRect(0, 0, this.canvas.width, this.canvas.height);
            this.hasSigned = false;
            this.signatureData = '';
        },

        submitDelivery() {
            if (!this.hasSigned || !this.visualOk || !this.funcOk) return;
            this.signatureData = this.canvas.toDataURL('image/png');
            this.$nextTick(() => this.$refs.deliveryForm.submit());
        }
    };
}
</script>
@endpush
@endsection
