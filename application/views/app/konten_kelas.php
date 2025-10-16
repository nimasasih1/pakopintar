<div class="row">
    <div class="col-md-12">
        <div class="card">
            <div class="card-header collapsed" id="heading<?= $enroll_id ?>" data-toggle="collapse"
                data-target="#pkg<?= $enroll_id ?>" aria-controls="pkg<?= $enroll_id ?>" role="button"
                style="background-color: #fff;">
                <div class="span-title ml-2">

                    <table style="width: 100%;">
                        <tr>
                            <td style="width: 80%;"> <?= $class_name['class_name'] ?>
                            </td>
                            <td style="width: 15%;"></td>
                            <td style="width: 5%;">
                                <?php if($class_name['is_finished'] == 0) { ?>
                                    <i class="fas fa-check-circle text-success"></i>
                                <?php } else { ?>
                                    <i class="fas fa-spinner text-secondary"></i>
                                <?php } ?>
                                </td>
                        </tr>
                    </table>

                </div>
            </div>
            <div class="card-body collapse" id="pkg<?= $enroll_id ?>">
                <div class="row">
                    <div class="col-md-12">
                        <table class="table">
                            <!-- PRETEST -->
                            <?php foreach ($progress_kelas as $key => $value) {
                                if ($value['progress_name'] == 'PRETEST') { ?>
                                    <tr>
                                        <td style="width: 5%;"><i class="fas fa-pencil-alt"></i></td>
                                        <td style="width: 65%;"><a
                                                href="<?= base_url('app/pretest/' . $value['enroll_id']) ?>">Pretest</a></td>
                                        <td style="width: 15%;">-</td>
                                        <td style="width: 5%;">
                                            <?php if ($value['is_taken'] == 'Y') { ?>
                                                <i class="fas fa-check-circle text-success"></i>
                                            <?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
                                            <?php } else { ?>

                                            <?php } ?>
                                        </td>

                                    </tr>
                                <?php }
                            } ?>

                            <!-- MATERI -->
                            <tr>
                                <td style="vertical-align: top !important;"><i class="fas fa-list-alt mt-4"></i></td>
                                <td colspan="3" style="padding: 0px !important;">
                                    <div class="tab-content" id="v-pills-tabContent">
                                        <div class="tab-pane active show" id="v-pills-home-icons" role="tabpanel"
                                            aria-labelledby="v-pills-home-tab-icons">
                                            <div class="accordion accordion-secondary">
                                                <div class="card" style="margin-bottom: 0px;">
                                                    <div class="card-header collapsed" id="heading<?= $enroll_id ?>"
                                                        data-toggle="collapse" data-target="#collapse<?= $enroll_id ?>"
                                                        aria-expanded="true" aria-controls="collapse<?= $enroll_id ?>"
                                                        role="button" style="background-color: #fff;">
                                                        <div class="span-title ml-2">
                                                            Materi
                                                        </div>
                                                        <div class="span-mode"></div>
                                                    </div>
                                                    <div id="collapse<?= $enroll_id ?>" class="collapse"
                                                        aria-labelledby="heading<?= $enroll_id ?>"
                                                        data-parent="#accordion" style="background-color: #fff">
                                                        <table class="table tb-accor-materi">

                                                            <?php foreach ($progress_kelas as $key => $value) {
                                                                if ($value['progress_name'] == 'MATERI') {

                                                                    $class_name_uri = preg_replace("/[^A-Za-z0-9 ]/", '', $value['class_materi_name']);
                                                                    $class_name_uri = str_replace(' ', '-', $class_name_uri);
                                                                    $class_name_uri = strtolower($class_name_uri);
                                                                    ?>
                                                                    <tr
                                                                        class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
                                                                        <td style="width: 92%"><a
                                                                                href="<?= ($value['IS_LOCKED'] == 'N') ? base_url('app/class_materi/') . $value['enroll_id'] . '/' . $value['class_id'] . '/' . $value['class_materi_id'] . '/' . 0 : '#' ?>"><i
                                                                                    class="fas fa-play-circle mr-2"></i>
                                                                                <?= $value['class_materi_name'] ?></a></td>
                                                                        <td style="width: 7.5%">
                                                                            <?php if ($value['is_taken'] == 'Y') { ?>
                                                                                <i class="fas fa-check-circle text-success"></i>
                                                                            <?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
                                                                            <?php } else { ?>
                                                                                    <i class="fas fa-lock text-danger"></i>
                                                                            <?php } ?>
                                                                        </td>
                                                                    </tr>

                                                                <?php }
                                                            } ?>
                                                        </table>
                                                    </div>

                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </td>
                            </tr>

                            <!-- PENGAYAAM -->
                            <?php foreach ($progress_kelas as $key => $value) {
                                if ($value['progress_name'] == 'PENGAYAAN') { ?>
                                    <tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
                                        <td><i class="fas fa-paperclip"></i></td>
                                        <td style="width: 65%;"><a
                                                href="<?= base_url('app/pengayaan/' . $value['enroll_id']) ?>">Pengayaan</a>
                                        </td>
                                        <td style="width: 15%;"></td>
                                        <td style="width: 5%;">
                                            <?php if ($value['is_taken'] == 'Y') { ?>
                                                <i class="fas fa-check-circle text-success"></i>
                                            <?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
                                            <?php } else { ?>
                                                    <i class="fas fa-lock text-danger"></i>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php }
                            } ?>

                            <!-- POSTTEST -->
                            <?php foreach ($progress_kelas as $key => $value) {
                                if ($value['progress_name'] == 'POSTTEST') { ?>

                                    <tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
                                        <td><i class="fas fa-pen-square"></i></td>
                                        <td><a
                                                href="<?= ($value['IS_LOCKED'] == 'N') ? base_url('app/posttest/' . $value['enroll_id']) : '#' ?>">Post
                                                Test</a></td>
                                        <td style="width: 15%;"></td>
                                        <td style="width: 5%;">
                                            <?php if ($value['is_taken'] == 'Y') { ?>
                                                <i class="fas fa-check-circle text-success"></i>
                                            <?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
                                            <?php } else { ?>
                                                    <i class="fas fa-lock text-danger"></i>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php }
                            } ?>

                            <!-- ASSIGNMENT -->
                            <!-- <?php foreach ($progress_kelas as $key => $value) {
                                if ($value['progress_name'] == 'ASSIGNMENT') { ?>

                                                <tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
                                                    <td><i class="fas fa-file-alt"></i></td>
                                                    <td><a href="<?= ($value['IS_LOCKED'] == 'N') ? base_url('app/assignment/' . $value['enroll_id'] . '/' . $value['class_materi_name']) : '#' ?>">Assignment</a></td>
                                                    <td style="width: 15%;"></td>
                                                    <td style="width: 5%;">
                                                        <?php if ($value['is_taken'] == 'Y') { ?>
                                                            <i class="fas fa-check-circle text-success"></i>
                                                        <?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
                                                        <?php } else { ?>
                                                            <i class="fas fa-lock text-danger"></i>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                        <?php }
                            } ?> -->

                            <!-- FEEDBACK -->
                            <?php foreach ($progress_kelas as $key => $value) {
                                if ($value['progress_name'] == 'FEED_BACK') { ?>

                                    <tr class="<?= ($value['IS_LOCKED'] == 'N') ? '' : 'locked' ?>">
                                        <td><i class="fas fa-comment-dots"></i></td>
                                        <td><a
                                                href="<?= ($value['IS_LOCKED'] == 'N') ? base_url('app/feed_back/') . $value['enroll_id'] . '/' . $value['class_id'] : '#' ?>">Feed
                                                Back</a></td>
                                        <td style="width: 15%;"></td>
                                        <td style="width: 5%;">
                                            <?php if ($value['is_taken'] == 'Y') { ?>
                                                <i class="fas fa-check-circle text-success"></i>
                                            <?php } else if ($value['CUR_PROGRESS'] == 'Y') { ?>
                                            <?php } else { ?>
                                                    <i class="fas fa-lock text-danger"></i>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                <?php }
                            } ?>

                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>