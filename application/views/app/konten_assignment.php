<div class="row">
    <div class="col-md-12">
        <?php foreach ($progress_package as $key => $value) { ?>
            <a href="<?= base_url('app/assignment_package/' . $value['package_id']) ?> ">
                <div class="card">
                    <div class="card-body" id="pkgasscnt<?= $package_id ?>">
                        <div class="row">
                            <div class="col-md-12">
                                <table style="width: 100%;">
                                    <tr>
                                        <td style="width: 80%;"> ASSIGNMENT
                                        </td>
                                        <td style="width: 15%;"></td>
                                        <td style="width: 5%;">
                                            <?php if($upl_asg == null) { ?>
                                                <i class="fas fa-spinner text-secondary"></i>
                                            <?php } else { ?>
                                                <i class="fas fa-check-circle text-success"></i>
                                            <?php } ?>
                                        </td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </a>
        <?php }
        ?>
    </div>
</div>