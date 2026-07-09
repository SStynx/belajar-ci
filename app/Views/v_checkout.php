<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-6">
        <?= form_open('buy', 'class="row g-3"') ?>

        <?= form_hidden('username', session()->get('username')) ?>

        <?= form_input([
            'type' => 'hidden', 
            'name' => 'total_harga', 
            'id' => 'total_harga']) ?>

        <div class="col-12">
            <?= form_label('Nama', 'nama', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'nama',
                'id'       => 'nama',
                'class'    => 'form-control',
                'value'    => session()->get('username'),
                'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_label('Alamat', 'alamat', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'  => 'alamat',
                'id'    => 'alamat',
                'class' => 'form-control']) ?>
        </div>
        <div class="col-12">
            <?= form_label('Kode Voucher', 'voucher_code', ['class' => 'form-label']) ?>
            <div class="input-group">
                <?= form_input([
                    'name'        => 'voucher_code',
                    'id'          => 'voucher_code',
                    'class'       => 'form-control',
                    'placeholder' => 'Masukkan kode voucher jika ada']) ?>
                <button class="btn btn-outline-secondary" type="button" id="btn_pakai_voucher">Pakai</button>
            </div>
        </div> 
        <div class="col-12"> 
            <?= form_label('Kelurahan', 'kelurahan', ['class' => 'form-label']) ?>
            <?= form_dropdown('kelurahan', [], '', ['id' => 'kelurahan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12"> 
            <?= form_label('Layanan', 'layanan', ['class' => 'form-label']) ?> 
            <?= form_dropdown('layanan', [], '', ['id' => 'layanan', 'class' => 'form-control']) ?>
        </div>
        <div class="col-12">
            <?= form_label('Ongkir', 'ongkir', ['class' => 'form-label']) ?>
            <?= form_input([
                'name'     => 'ongkir',
                'id'       => 'ongkir',
                'class'    => 'form-control',
                'readonly' => true]) ?>
        </div>
        <div class="col-12">
            <?= form_submit(
                'submit',
                'Buat Pesanan',
                ['class' => 'btn btn-primary']) ?>
        </div>

        <?= form_close() ?> 
    </div>
    <div class="col-lg-6">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Nama</th>
                    <th scope="col">Harga</th>
                    <th scope="col">Jumlah</th>
                    <th scope="col">Sub Total</th>
                </tr>
            </thead>
            <tbody>
                <?php 
                if (!empty($items)) :
                    foreach ($items as $index => $item) :
                        $diskon_persen = $item['options']['diskon'] ?? 0;
                        $harga_setelah_diskon = hitung_diskon($item['price'], $diskon_persen);
                        $subtotal_item = $harga_setelah_diskon * $item['qty'];
                ?>
                        <tr>
                            <td>
                                <?= $item['name'] ?>
                                <?php if ($diskon_persen > 0) : ?>
                                    <br><span class="badge bg-danger">Diskon <?= $diskon_persen ?>%</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($diskon_persen > 0) : ?>
                                    <small class="text-muted text-decoration-line-through">
                                        <?= number_to_currency($item['price'], 'IDR') ?>
                                    </small><br>
                                    <span class="text-danger fw-bold">
                                        <?= number_to_currency($harga_setelah_diskon, 'IDR') ?>
                                    </span>
                                <?php else : ?>
                                    <?= number_to_currency($item['price'], 'IDR') ?>
                                <?php endif; ?>
                            </td>
                            <td><?= $item['qty'] ?></td>
                            <td><?= number_to_currency($subtotal_item, 'IDR') ?></td>
                        </tr>
                <?php
                    endforeach;
                endif;
                ?>
                <tr>
                    <td colspan="2"></td>
                    <td>Subtotal</td>
                    <td><?= number_to_currency($total, 'IDR') ?></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td>Biaya Jasa</td>
                    <td><span id="biaya_jasa_tampil">IDR 0</span></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td>Voucher</td>
                    <td><span id="voucher_tampil" class="text-danger">- IDR 0</span></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td>Bonus Mouse</td>
                    <td><span id="free_mouse_tampil" class="text-success">IDR 0</span></td>
                </tr>
                <tr>
                    <td colspan="2"></td>
                    <td>Total</td>
                    <td><span id="total"><?= number_to_currency($total, 'IDR') ?></span></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
<?= $this->endSection() ?>
<?= $this->section('script') ?>
<script>
$(document).ready(function() {
    let ongkir = 0;
    let subtotal = <?= $total ?>;
    hitungTotal();

    function hitungTotal() {
        let biaya_jasa = (subtotal <= 10000000) ? (subtotal * 0.01) : (subtotal * 0.02);

        let voucher_code = $("#voucher_code").val(); 
        let persen_diskon = 0;

        if (voucher_code === 'PROMO2025') {
            persen_diskon = 0.10;
        } else if (voucher_code === 'PROMO2026') {
            persen_diskon = 0.15;
        } else if (voucher_code === 'AKHIRTAHUN') {
            persen_diskon = 0.25;
        }
        let diskon_voucher = subtotal * persen_diskon;

        let free_mouse = (subtotal > 15000000) ? 150000 : 0;

        let total = subtotal - diskon_voucher + biaya_jasa - free_mouse + ongkir;

        $("#biaya_jasa_tampil").text("IDR " + biaya_jasa.toLocaleString('id-ID'));
        $("#voucher_tampil").text("- IDR " + diskon_voucher.toLocaleString('id-ID'));
        
        if (free_mouse > 0) {
            $("#free_mouse_tampil").text("- IDR " + free_mouse.toLocaleString('id-ID') + " (Free Mouse)");
        } else {
            $("#free_mouse_tampil").text("IDR 0");
        }

        $("#ongkir").val(ongkir);
        $("#total").text(`IDR ${total.toLocaleString('id-ID')}`);
        $("#total_harga").val(total); 
    }

    
    $(document).on('click', '#btn_pakai_voucher', function() {
        hitungTotal();
    });
	$('#kelurahan').select2({
	    placeholder: 'Cari daerah tujuan',
	    minimumInputLength: 3,
        ajax: {
            url: '<?= site_url('ajax/destinations') ?>',
            dataType: 'json',
            delay: 300,
            data: function(params) {
                return {
                    q: params.term
                };
            },
            processResults: function(data) {
                return data;
            },
            cache: true
        } 
	});
    $("#kelurahan").on('change', function () {
        let id_kelurahan = $(this).val();

        $("#layanan").empty();
        ongkir = 0;
        hitungTotal(); 

        $.ajax({
            url: "<?= site_url('ajax/costs') ?>", 
            dataType: "json",
            data: {
                destination: id_kelurahan
            },
            success: function (data) { 
                data.forEach(function (item) {
                    $("#layanan").append(
                        $('<option>', {
                            value: item.cost,
                            text: `${item.description} (${item.service}) : estimasi ${item.etd}`
                        })
                    );
                });
            }
        });
    });

    $("#layanan").on('change', function() {
        ongkir = parseInt($(this).val());
        hitungTotal();
    }); 
});
</script>
<?= $this->endSection() ?>