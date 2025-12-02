<?php
/**
 *
 *  The template for displaying the footer
 *
 *  Contains the footer sidebars, social items,
 *  content copyright, theme copyright
 *
 *  @package WordPress
 *  @subpackage Materialize
 *  @since Materialize 1.0
 */
?>
        <footer>
            <?php
                $are_active_sidebras =  is_active_sidebar( 'footer-first' ) ||
                                        is_active_sidebar( 'footer-second' ) ||
                                        is_active_sidebar( 'footer-third' ) ||
                                        is_active_sidebar( 'footer-fourth' );

                if( $are_active_sidebras || (bool)get_theme_mod( 'mythemes-default-content', true ) ){
            ?>
                    <!-- footer sidebars -->
                    <aside class="mythemes-footer-sidebars">

                        <!-- the sidebars container ( align to center ) -->
                        <div class="container">
                            <div class="row">

                                <!-- first footer sidebar -->
                                <div class="col s12 m6 l3">
                                    <?php get_sidebar( 'footer-first' ); ?>
                                </div>

                                <!-- second footer sidebar -->
                                <div class="col s12 m6 l3">
                                    <?php get_sidebar( 'footer-second' ); ?>
                                </div>

                                <!-- third footer sidebar -->
                                <div class="col s12 m6 l3">
                                    <?php get_sidebar( 'footer-third' ); ?>
                                </div>

                                <!-- fourth footer sidebar -->
                                <div class="col s12 m6 l3">
                                    <?php get_sidebar( 'footer-fourth' ); ?>
                                </div>

                            </div>
                        </div><!-- .container -->
                    </aside><!-- .mythemes-footer-sidebars -->
            <?php
                }
            ?>

            <!-- dark mask social and copyright wrapper -->
            <div class="mythemes-dark-mask">

                <?php

                    $social_items = array(
                        'github',           'gitlab',           'instagram',        'evernote',     'vimeo',
                        'vimeo-circled',    'twitter', 			'skype',		    'renren',       'rdio',
                        'linkedin',         'behance',          'dropbox',          'flickr', 	 	'vkontakte',
                        'facebook',         'tumblr',           'picasa',			'dribbble',		'stumbleupon',
                        'lastfm', 		    'gplus',            'google-circles', 	'youtube-play', 'youtube',
                        'pinterest',        'smashing',         'soundcloud', 		'flattr',		'odnoklassniki',
                        'mixi',             'reddit',           'rss'
                    );


                    //$rss        = esc_url( get_theme_mod( 'mythemes-rss', esc_url( get_bloginfo('rss2_url') ) ) );

                    $empty_social_items = true;

                    foreach( $social_items as $item ){
                        $url = esc_url( get_theme_mod( "mythemes-{$item}" ) );

                        if( $item == 'rss' ){
                            if( (bool)get_theme_mod( 'mythemes-display-rss', true ) ){
                                $empty_social_items = $empty_social_items && empty( $url );
                            }

                            continue;
                        }

                        $empty_social_items = $empty_social_items && empty( $url );
                    }

                    if( !$empty_social_items ){
                ?>
                        <!-- social items -->
                        <div class="container mythemes-social">
                            <div class="row">

                                <div class="col s12">
                                    <?php
                                        foreach( $social_items as $item ){
                                            $url = esc_url( get_theme_mod( "mythemes-{$item}" ) );

                                            if( $item == 'rss' ){
                                                if( (bool)get_theme_mod( 'mythemes-display-rss', true ) && !empty( $url ) ){
                                                    echo '<a href="' . esc_url( $url ) . '" class="btn-floating waves-effect waves-light materialize-icon-' . esc_attr( $item ) . '" target="_blank" rel="nofollow"></a>';
                                                }

                                                continue;
                                            }

                                            if( !empty( $url ) ){
                                                echo '<a href="' . esc_url( $url ) . '" class="btn-floating waves-effect waves-light materialize-icon-' . esc_attr( $item ) . '" target="_blank" rel="nofollow"></a>';
                                            }
                                        }
                                    ?>
                                </div>
                            </div>
                        </div><!-- .mythemes-social -->
                <?php
                    }
                ?>

                <!-- copyright -->
                <div class="mythemes-copyright" style="padding: 20px;">

                    <!-- copyright container ( align to center ) -->
                    <div class="container">
                        <div class="row">

                            <div class="col s12">
								<div class="copyright">Copyright © <?php echo date('Y'); ?> <a href="https://ngnl.fandom.com/zh/" target="_blank" title="zh.ngnl-team">游戏人生中文Wiki♙编辑组</a></div>
								<div class="skin-copyright"><span title="skin">Materialize, designed by <a href="http://mythem.es/" target="_blank" title="myThem.es" class="mythemes">myThem.es</a></span> ♟ <span title="local theme">NgnlTheme, designed by zh.ngnl-team.</span></div>
								<div class="beian-description">ICP网站备案/许可证号: <a href="http://beian.miit.gov.cn/publish/query/indexFirst.action" target="_blank">鄂ICP备18025860号-2</a></div>
                            </div>

                        </div>
                    </div><!-- .container -->
                </div><!-- .mythemes-copyright -->
            </div>

        </footer>

        <?php wp_footer(); ?>

    </body>
</html>
