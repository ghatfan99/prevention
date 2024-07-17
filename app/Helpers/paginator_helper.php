<?php

use phpDocumentor\Reflection\Types\Boolean;

if (!function_exists('pagination')) {

    function pagination(
        string $zoneresult = null,
        string $charge = null,
        string $nbrPage = "1",
        string $pageRecherche = "1",
        string $linkPage_beforePage = null,
        string $linkPage_afterPage = null,
        string $idformsearch = null,
        string $fonctionToexecute = null,
        string $displaysortby = null,
        string $displaytextsearch = null,
        string $nombreDeMessagesParPage = null,
        string $avoidscroll = null,
        array &$paramFonctionToexecute = []
    ) {
        $idformsearch = null;
        $hrefavoidscroll = ($avoidscroll == true) ? 'javascript:void(0)' : 'javascript:scrollByBody()';
        if (!empty($fonctionToexecute) && $fonctionToexecute == 'setValidSearch') {
            $idformsearch = $paramFonctionToexecute[0];
        }
?>

        <!-- START pagination -->
        <div class="container">
            <div class="">
                <nav aria-label="Page navigation">
                    <?php
                    $nombreDePages = $nbrPage;
                    $page = (intval($pageRecherche) != 0) ? intval($pageRecherche) : 1;

                    $page_start = $page;
                    $page_end = $page;
                    ?>
                    <ul class="pagination font-weight-bold justify-content-center">
                        <li class="page-item">
                            <?php /* <a class="page-link" href="<?php echo $he_ajustLink.$linkPage; ?>/1" aria-label="Previous"> */ ?>
                            <?php
                            $goodpage = 1;
                            $link_href = $linkPage_beforePage . $goodpage . $linkPage_afterPage;
                            $onclick = '';
                            if ($fonctionToexecute == 'setValidSearch') {
                                $onclick = 'onclick="setValidSearch(\'' . $idformsearch . '\', \'' . $goodpage . '\');"';
                                $link_href = 'javascript:void(0)';
                            }
                            ?>
                            <a class="page-link text-custom-primary" <?php echo $onclick; ?> href="<?php echo $link_href; ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;&laquo;&laquo; </span>
                                <!-- <span class="sr-only">Previous</span> -->
                            </a>
                        </li>

                        <li class="page-item">
                            <?php /* <a class="page-link" href="<?php echo $he_ajustLink.$linkPage; ?>/<?php if($page_start>1){ $page_start--; echo $page_start; }else{echo '1';} ?>" aria-label="Previous"> */ ?>
                            <?php
                            $goodpage = ($page_start > 1) ? (--$page_start) : 1;
                            $link_href = $linkPage_beforePage . $goodpage . $linkPage_afterPage;
                            $onclick = '';
                            if ($fonctionToexecute == 'setValidSearch') {
                                $onclick = 'onclick="setValidSearch(\'' . $idformsearch . '\', \'' . $goodpage . '\');"';
                                $link_href = 'javascript:void(0)';
                            }
                            ?>
                            <a class="page-link text-custom-primary" <?php echo $onclick; ?> href="<?php echo $link_href; ?>" aria-label="Previous">
                                <span aria-hidden="true">&laquo;</span>
                                <!-- <span class="sr-only">Previous</span> -->
                            </a>
                        </li>

                        <?php
                        $nbr_link = 5;
                        $middle_link = ceil($nbr_link / 2);

                        $diff = intval($nombreDePages) - intval($page);
                        if ($diff > $middle_link) {
                            $maxdisplay = $page + $middle_link;
                        } else {
                            $maxdisplay = $page + $diff;
                        }


                        $diff2 = intval($page) - $middle_link;
                        if ($diff2 > $middle_link) {
                            $startplay = $diff2;
                        } else {
                            $startplay = 1;
                            $diff2 = 0;
                        }

                        //for ($i = 1; $i <= $nombreDePages; $i++) {
                        for ($i = $startplay; $i <= $maxdisplay; $i++) {
                        ?>
                            <!-- active_custom -->
                            <li class="page-item <?php if ($page == $i) {
                                                        echo 'active ';
                                                    } ?>">
                                <?php /* <a  class="page-link" href="<?php echo $he_ajustLink.$linkPage; ?>/<?php echo $i; ?>"><?php echo $i; ?></a> */ ?>
                                <?php
                                $goodpage = $i;
                                $link_href = $linkPage_beforePage . $goodpage . $linkPage_afterPage;
                                $onclick = '';
                                if ($fonctionToexecute == 'setValidSearch') {
                                    $onclick = 'onclick="setValidSearch(\'' . $idformsearch . '\', \'' . $goodpage . '\');"';
                                    $link_href = 'javascript:void(0)';
                                }
                                ?>
                                <a class="page-link <?php if ($page != $i) {
                                                        echo ' text-custom-primary ';
                                                    } ?>" <?php echo $onclick; ?> href="<?php echo $link_href; ?>"><?php echo $i; ?></a>
                            </li>

                        <?php
                        } //end for
                        ?>

                        <li class="page-item">
                            <?php /* <a class="page-link" href="<?php echo $he_ajustLink.$linkPage; ?>/<?php if($page_end<$nombreDePages){ $page_end++; echo $page_end;  }else{echo $nombreDePages;} ?>" aria-label="Next"> */ ?>
                            <?php
                            $goodpage = ($page_end < $nombreDePages) ? (++$page_end) : $nombreDePages;
                            $link_href = $linkPage_beforePage . $goodpage . $linkPage_afterPage;
                            $onclick = '';
                            if ($fonctionToexecute == 'setValidSearch') {
                                $onclick = 'onclick="setValidSearch(\'' . $idformsearch . '\', \'' . $goodpage . '\');"';
                                $link_href = 'javascript:void(0)';
                            }
                            ?>
                            <a class="page-link text-custom-primary" <?php echo $onclick; ?> href="<?php echo $link_href; ?>" aria-label="Next">
                                <span aria-hidden="true">&raquo;</span>
                                <!-- <span class="sr-only">Next</span> -->
                            </a>
                        </li>

                        <li class="page-item">
                            <?php /* <a class="page-link" href="<?php echo $he_ajustLink.$linkPage; ?>/<?php echo $nombreDePages; ?>" aria-label="Next"> */ ?>
                            <?php
                            $goodpage = $nombreDePages;
                            $link_href = $linkPage_beforePage . $goodpage . $linkPage_afterPage;
                            $onclick = '';
                            if ($fonctionToexecute == 'setValidSearch') {
                                $onclick = 'onclick="setValidSearch(\'' . $idformsearch . '\', \'' . $goodpage . '\');"';
                                $link_href = 'javascript:void(0)';
                            }
                            ?>
                            <a class="page-link text-custom-primary" <?php echo $onclick; ?> href="<?php echo $link_href; ?>" aria-label="Next">
                                <span aria-hidden="true"> <span class="rounded-circle bg-custom text-white pl-1 pr-1"> <?php echo $goodpage ?> </span> &raquo;&raquo;&raquo;</span>
                                <!-- <span class="sr-only">Next</span> -->
                            </a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
        <!-- END pagination -->

<?php
    }
}

if (!function_exists('nombreDeMessagesParPage')) {

    function nombreDeMessagesParPage()
    {
        return 20;
    }
}

if (!function_exists('array_replace_empty_value')) {

    /**
     * array_replace_empty_value
     * 
     * remplacer les valeurs vide ( '' et null) dans un tableau
     *
     * @param  mixed $param
     * @param  mixed $replace_by
     * @return mixed
     */
    function array_replace_empty_value(array $param, string $replace_by = '-')
    {
        if (is_array($param) && !empty($param)) {
            $new_array = array_filter($param);
            if (count($new_array) != count($param)) {
                foreach ($param as $key => $value) {
                    if ($value == '' || $value === null) {
                        $param[$key] = $replace_by;
                    }
                }
            }
        }

        return $param;
    }
}
?>