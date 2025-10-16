<?php $this->load->view('admin/base/header'); ?>

<style>
    /* === STYLING === */
    .child-class {
        display: block;
        width: 100%;
        height: 250px;
        overflow: hidden;
        border-radius: 4px 4px 0 0;
        background-size: cover;
        background-position: center;
    }

    .card-body h5 {
        font-weight: bold;
    }

    .tag-badge {
        display: inline-block;
        background-color: #f0f0f0;
        color: #007bff;
        border-radius: 4px;
        font-size: 12px;
        padding: 3px 8px;
        margin: 2px;
    }

    .tag-badge:hover {
        background-color: #007bff;
        color: white;
        text-decoration: none;
    }

    .comment {
        border-bottom: 1px solid #eee;
        padding: 5px 0;
    }

    /* Perbaikan supaya header tidak tertimpa sidebar */
    .panel-header {
        position: relative;
        z-index: 5;
    }

    /* Container PDF khusus */
    .pdf-container {
        margin-top: 120px;
        /* aman dari header biru */
        padding-left: 15px;
        padding-right: 15px;
    }

    /* Grid PDF agar dekat sidebar */
    .pdf-grid-row {
        margin-left: 0;
        margin-right: 0;
    }

    .container.py-4 {
        position: relative;
        z-index: 1;
    }

    .main-panel {
    margin-top: -30px; /* atau 0px jika ingin menempel */
    padding: 0px;
    }

</style>

<div class="main-panel">
    <div class="pdf-container">
        <!-- Panel Header -->
        <div class="panel-header bg-primary-gradient rounded-bottom shadow-sm">
            <div class="page-inner py-3">
                <div class="d-flex align-items-left align-items-md-center flex-column flex-md-row">
                    <div>
                        <h2 class="text-white pb-2 fw-bold">Daftar File Infografis (PDF)</h2>
                        <h5 class="text-white op-7 mb-2">Data semua file PDF yang sudah diunggah</h5>
                    </div>
                    <div class="ml-md-auto py-2 py-md-0">
                        <button class="btn btn-info btn-round" onclick="window.location.href='<?= base_url('admin/pdf_new') ?>'">
                            <i class="fa fa-arrow-left"></i> Kembali
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Search -->
        <div class="card p-3 mb-3 shadow-sm mt-3">
            <form method="get" action="<?= base_url('admin/pdf_preview'); ?>">
                <div class="input-group">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul atau tag..." value="<?= htmlspecialchars($this->input->get('search')) ?>">
                    <div class="input-group-adminend">
                        <button class="btn btn-primary" type="submit"><i class="fa fa-search"></i> Cari</button>
                    </div>
                </div>
            </form>
        </div>

        <!-- Grid PDF -->
        <div class="row g-3 pdf-grid-row">
            <?php if (!empty($pdf_files)): ?>
                <?php foreach ($pdf_files as $pdf): ?>
                    <div class="col-md-4 col-lg-3">
                        <div class="card shadow-sm h-100">
                            <div class="child-class" style="background-image: url('<?= !empty($pdf->cover) ? base_url($pdf->cover) : base_url('assets/img/default-cover.png') ?>');"></div>
                            <div class="card-body d-flex flex-column">
                                <h5 class="fw-bold"><?= htmlspecialchars($pdf->judul) ?></h5>
                                <?php if (!empty($pdf->tags)): ?>
                                    <div class="mb-2">
                                        <?php foreach (explode(',', $pdf->tags) as $tag): ?>
                                            <a href="<?= base_url('admin/pdf_new?search=' . urlencode(trim($tag))) ?>" class="tag-badge"><?= htmlspecialchars(trim($tag)) ?></a>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>
                                <p class="text-muted small mb-2" style="max-height: 70px; overflow-y: auto;"><?= nl2br(htmlspecialchars($pdf->deskripsi)) ?></p>
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <button class="btn btn-sm btn-primary" data-toggle="modal" data-target="#pdfModal<?= $pdf->id ?>">
                                        <i class="fa fa-eye"></i> Lihat PDF
                                    </button>
                                    <span class="badge badge-secondary"><i class="fa fa-chart-line"></i> <?= $pdf->views_count ?></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal PDF -->
                    <div class="modal fade modal-pdf" id="pdfModal<?= $pdf->id ?>" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
                            <div class="modal-content">
                                <div class="modal-header bg-primary text-white">
                                    <!-- Status dot -->
                                    <?php
                                    $status_color = ($pdf->status == 'active') ? 'green' : 'red';
                                    ?>
                                    <span style="width:12px; height:12px; background-color:<?= $status_color ?>; border-radius:50%; display:inline-block; margin-right:10px;"></span>
                                    <h5 class="modal-title d-inline"><?= htmlspecialchars($pdf->judul) ?></h5>
                                    <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
                                </div>
                                <div class="modal-body d-flex" style="gap:20px;">
                                    <!-- Left side PDF info -->
                                    <div class="left-side" style="flex:1; max-height:580px; display:flex; flex-direction:column; position:relative;">

                                        <!-- Konten scrollable -->
                                        <div style="overflow-y:auto; flex:1; padding-bottom:60px;"> <!-- padding-bottom agar tombol tidak menutupi konten -->
                                            <?php $status_color = ($pdf->status == 'active') ? 'green' : 'red'; ?>
                                            <div class="d-flex align-items-center mb-2">
                                                <span style="width:12px; height:12px; background-color:<?= $status_color ?>; border-radius:50%; display:inline-block; margin-right:10px;"></span>
                                                <h5 class="mb-0"><?= htmlspecialchars($pdf->judul) ?></h5>
                                            </div>

                                            <!-- Uploaded by -->
                                            <p><strong></strong> <?= isset($pdf->adminload_by) ? htmlspecialchars($pdf->adminload_by) : '-' ?></p>

                                            <img src="<?= !empty($pdf->cover) ? base_url($pdf->cover) : base_url('assets/img/default-cover.png') ?>" style="width:100%; max-height:250px; object-fit:cover;" class="mb-2">

                                            <p><?= nl2br(htmlspecialchars($pdf->deskripsi)) ?></p>
                                            <small class="text-muted"><i class="fa fa-calendar"></i> <?= date('d M Y', strtotime($pdf->created_at)) ?></small>
                                        </div>

                                        <!-- Tombol tetap di bawah, tidak ikut scroll -->
                                        <div style="flex-shrink:0; padding:5px;">
                                            <a href="<?= base_url($pdf->file_path) ?>" target="_blank" class="btn btn-primary btn-block pdf-footer-btn" data-pdf-id="<?= $pdf->id ?>">
                                                <i class="fa fa-file-pdf"></i> Buka PDF
                                            </a>
                                        </div>
                                    </div>

                                    <!-- Right side: Comments -->
                                    <div class="right-side" style="flex:1; max-height:580px; overflow-y:auto; border-left:1px solid #ddd; padding-left:15px; display:flex; flex-direction:column;">
                                        <!-- User logged in -->
                                        <div class="mb-3 d-flex align-items-center">
                                            <div style="width:35px; height:35px; border-radius:50%; margin-right:10px; overflow:hidden;">
                                                <?php if ($this->session->userdata('foto')): ?>
                                                    <img src="<?= base_url($this->session->userdata('foto')) ?>" style="width:100%; height:100%; object-fit:cover;">
                                                <?php else: ?>
                                                    <div style="width:100%; height:100%; background-color:#ccc;"></div>
                                                <?php endif; ?>
                                            </div>
                                            <strong><?= htmlspecialchars($this->session->userdata('display_name') ?: $this->session->userdata('username')) ?></strong>
                                        </div>

                                        <!-- Form komentar -->
                                        <div class="mb-3">
                                            <textarea id="new-comment-<?= $pdf->id ?>" class="form-control mb-1" placeholder="Comment..." rows="2"></textarea>
                                            <button class="btn btn-sm btn-primary" onclick="postComment(<?= $pdf->id ?>)">Post</button>
                                        </div>

                                        <!-- Comments list -->
                                        <div id="comments-list-<?= $pdf->id ?>" style="overflow-y:auto; flex:1;"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center mt-5">
                    <h5 class="text-muted">Belum ada file PDF yang diunggah.</h5>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php $this->load->view('admin/base/base_js'); ?>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
    function postComment(pdfId) {
        var isi = $('#new-comment-' + pdfId).val();
        if (!isi) return alert('Komentar tidak boleh kosong');

        $.post('<?= base_url("admin/post_comment") ?>', {
            pdf_id: pdfId,
            isi_komentar: isi
        }, function(res) {
            let data = JSON.parse(res);
            if (data.status == 'success') {
                $('#new-comment-' + pdfId).val('');
                loadComments(pdfId);
            } else alert(data.message);
        });
    }

    function postReply(commentId) {
        let isi = $('#reply-input-' + commentId).val();
        if (!isi) return alert('Reply kosong');

        $.post('<?= base_url("admin/post_reply") ?>', {
            parent_id: commentId,
            isi_komentar: isi
        }, function(res) {
            let data = JSON.parse(res);
            if (data.status == 'success') {
                $('#reply-input-' + commentId).val('');
                $('#reply-form-' + commentId).hide();
                let pdfId = $('#new-comment-' + commentId).closest('.right-side').find('textarea').attr('id').split('-')[2];
                loadComments(pdfId);
            } else alert(data.message);
        });
    }

    function toggleLike(commentId) {
        $.post('<?= base_url("admin/toggle_like") ?>', {
            comment_id: commentId
        }, function(res) {
            let data = JSON.parse(res);
            if (data.status == 'success') $('#like-count-' + commentId).text(data.likes);
        });
    }

    function loadComments(pdfId) {
        $.get('<?= base_url("admin/get_comments") ?>/' + pdfId, function(res) {
            let comments = JSON.parse(res);
            let html = '';
            if (comments.length) {
                comments.forEach(c => {
                    let displayName = c.display_name || c.username;
                    let fotoHTML = c.foto ? '<img src="<?= base_url() ?>' + c.foto + '" style="width:100%;height:100%;object-fit:cover;">' :
                        '<div style="width:100%;height:100%;background:#ccc;"></div>';
                    html += `<div class="card mb-2 p-2" style="border-radius:8px;">
            <div class="d-flex align-items-start">
                <div style="width:35px;height:35px;border-radius:50%;margin-right:10px;overflow:hidden;">${fotoHTML}</div>
                <div style="flex:1;">
                    <strong>${displayName}</strong>
                    <small class="text-muted ml-2">${c.tanggal_komentar}</small>
                    <p style="margin:2px 0;">${c.isi_komentar}</p>
                    <div class="d-flex align-items-center mb-1">
                        <button class="btn btn-sm btn-link p-0 mr-2" onclick="toggleLike(${c.id})">Like</button>
                        <span id="like-count-${c.id}">${c.likes}</span>
                        <button class="btn btn-sm btn-link p-0 ml-3" onclick="$('#reply-form-${c.id}').toggle()">Reply</button>
                    </div>
                    <div id="reply-form-${c.id}" style="display:none;">
                        <input type="text" id="reply-input-${c.id}" class="form-control form-control-sm mb-1" placeholder="Reply...">
                        <button class="btn btn-sm btn-primary" onclick="postReply(${c.id})">Post</button>
                    </div>
                </div>
            </div>
        </div>`;
                });
            } else html = '<p class="text-muted">Belum ada komentar.</p>';
            $('#comments-list-' + pdfId).html(html);
        });
    }

    $(document).ready(function() {
        $('.modal-pdf').on('shown.bs.modal', function() {
            let pdfId = $(this).attr('id').replace('pdfModal', '');
            loadComments(pdfId);
        });

        // Increment PDF views when open
        $('.pdf-footer-btn').on('click', function(e) {
            e.preventDefault();
            let pdfUrl = $(this).attr('href');
            let pdfId = $(this).data('pdf-id');
            $.post("<?= base_url('admin/increment_view'); ?>", {
                id: pdfId
            }, function() {
                window.open(pdfUrl, '_blank');
            });
        });
    });
</script>