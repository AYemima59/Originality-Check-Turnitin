<div class="panel" style="margin-top: 24px;">
    <div class="panel-heading">
        <div>
            <h2>Verifikasi & Audit Transaksi Top-Up</h2>
            <p>Periksa bukti transfer (termasuk transaksi auto-approved) dan kelola status pembayaran.</p>
        </div>
    </div>

    <div style="overflow-x: auto; margin-top: 16px;">
        <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
            <thead>
                <tr style="border-bottom: 1px solid #e2e8f0; color: #64748b;">
                    <th style="padding: 12px;">Tanggal</th>
                    <th style="padding: 12px;">User</th>
                    <th style="padding: 12px;">Paket & Kuota</th>
                    <th style="padding: 12px;">Nominal</th>
                    <th style="padding: 12px;">Bukti Transfer</th>
                    <th style="padding: 12px;">Status</th>
                    <th style="padding: 12px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transactions ?? [] as $trx)
                <tr style="border-bottom: 1px solid #f1f5f9;">
                    <td style="padding: 12px;">{{ $trx->created_at->format('d M Y H:i') }}</td>
                    <td style="padding: 12px;">
                        <strong>{{ $trx->user->name ?? '-' }}</strong><br>
                        <small style="color: #64748b;">{{ $trx->user->email ?? '' }}</small>
                    </td>
                    <td style="padding: 12px;">{{ $trx->package_name }} (+{{ $trx->quota_amount }} Token)</td>
                    <td style="padding: 12px;"><strong>Rp {{ number_format($trx->price, 0, ',', '.') }}</strong></td>
                    <td style="padding: 12px;">
                        @if($trx->proof_image)
                            <a href="{{ str_starts_with($trx->proof_image, 'data:') ? $trx->proof_image : asset('storage/' . $trx->proof_image) }}" target="_blank">
                                <img src="{{ str_starts_with($trx->proof_image, 'data:') ? $trx->proof_image : asset('storage/' . $trx->proof_image) }}" alt="Bukti" style="height: 48px; width: 48px; object-fit: cover; border-radius: 6px; border: 1px solid #cbd5e1;">
                            </a>
                        @else
                            <span style="color: #94a3b8;">Tidak ada</span>
                        @endif
                    </td>
                    <td style="padding: 12px;">
                        <span style="padding: 4px 10px; border-radius: 999px; font-size: 12px; font-weight: 600;
                            background: {{ in_array($trx->status, ['approved', 'verified']) ? '#dcfce7' : ($trx->status === 'rejected' ? '#fee2e2' : '#fef3c7') }};
                            color: {{ in_array($trx->status, ['approved', 'verified']) ? '#166534' : ($trx->status === 'rejected' ? '#991b1b' : '#92400e') }};">
                            {{ strtoupper($trx->status) }}
                        </span>
                    </td>
                    <td style="padding: 12px;">
                        <div style="display: flex; gap: 6px;">
                            @if(!in_array($trx->status, ['approved', 'verified']))
                            <form method="POST" action="{{ url('/admin/transactions/' . $trx->id . '/approve') }}">
                                @csrf
                                <button type="submit" class="tiny-btn" style="background: #16a34a; color: #fff; border: none;">Verifikasi</button>
                            </form>
                            @endif
                            @if($trx->status !== 'rejected')
                            <form method="POST" action="{{ url('/admin/transactions/' . $trx->id . '/reject') }}" onsubmit="return confirm('Tolak transaksi ini dan tarik kuota tokennya?')">
                                @csrf
                                <button type="submit" class="tiny-btn danger">Tolak</button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding: 20px; text-align: center; color: #64748b;">Belum ada data transaksi top-up.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>