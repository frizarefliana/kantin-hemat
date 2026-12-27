@props(['status'])
<span @class([
    'lencana',
    'bg-rose' => $status->value === 'menunggu',
    'bg-navy text-white' => $status->value === 'siap_diambil',
    'bg-white text-navy' => $status->value === 'selesai',
    'bg-white text-navy line-through' => $status->value === 'dibatalkan',
])>{{ $status->label() }}</span>
