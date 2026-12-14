<div class="signature-wrapper">
            <div class="signature-column">
                <div><strong>Pekerja</strong></div>
                <div>&nbsp;</div>
                <div class="signature-space-2"></div>
                <div class="signature-image-wrapper-2">
                    @if ($contract->employee_signature)
                        <img src="{{ asset('storage/' . $contract->employee_signature) }}" class="signature-image-2"
                            alt="Employee Signature">
                    @endif
                </div>
                <div class="signature-name-2">
                    {{ $contract->employee_name ?? '........................' }}
                </div>
                <div class="signature-title">&nbsp;</div>
            </div>

            <div class="signature-column">
                <div class="d-flex align-items-center mb-1">
                    <div>
                        <div class="d-flex align-items-center" style="padding-left: 50px;">
                            <!-- Teks dikunci di sini -->
                               <div style="width: 40px; margin-left: -30px;">
                              
                                    @php
                                        // ID user pembuat kontrak => file gambar di folder public/images
                                        $hrdImages = [
                                            2 => 'images/algy.jpg',
                                            3 => 'images/tantri_hrd.jpg',
                                        ];
                                    @endphp

                                    @if (isset($hrdImages[$contract->created_by]))
                                        <img src="{{ asset($hrdImages[$contract->created_by]) }}" alt=""
                                            style="width: 30px; height: 20px; opacity: 0.9; display: block;">
                                    @endif
                            </div>
                           <strong style="font-size: 12px;">PT BUKAKA TEKNIK UTAMA Tbk</strong>

                            <!-- Gambar dibungkus wadah dengan lebar statis agar tidak mendorong teks -->
                            <div style="width: 40px; margin-left: 10px;">
                                @if ($contract->hrd_qr_path)
                                    <img src="{{ asset('images/head_hrd_asya.jpeg') }}" alt=""
                                        style="width: 30px; height: 20px; opacity: 0.9; display: block;">
                                @endif
                            </div>
                        </div>
                        <div><strong style="font-size: 12px;">Cabang Balikpapan</strong></div>
                    </div>

                </div>
                <div class="signature-image-wrapper">
                    @if ($contract->head_qr_path)
                        <img src="{{ asset('storage/' . $contract->head_qr_path) }}" class="signature-image-10"
                            alt="QR Head Approval">
                    @endif
                </div>
                <div class="signature-name">Muslimin</div>
                <div class="signature-title">General Manager of Balikpapan Branch</div>
            </div>
        </div>