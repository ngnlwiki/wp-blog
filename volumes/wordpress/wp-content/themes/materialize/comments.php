<?php
/** <div class="comments-area"><p>评论功能已关闭。</p><p>您可以<a href="http://180.76.242.64/blog/index.php/2019/12/16/qq-group/">加入我们的QQ群</a>，一起讨论《No Game No Life 游戏人生》的相关内容！</p></div> **/
if( comments_open() ){
    if( is_user_logged_in() ){
        echo '<div id="comments" class="comments-list user-logged-in">';
    }
    else{
        echo '<div id="comments" class="comments-list">';
    }

    /**
     *
     *  If the current post is protected by a password and
     *  the visitor has not yet entered the password we will
     *  return early without loading the comments.
     */

    if ( post_password_required() ){
        echo '<p class="nopassword">';
        _e( '文章被密码保护，请输入密码来浏览评论' , 'materialize' );
        echo '</p>';
        echo '</div>';
        return;
    }

    // check if exists WordPress comments
    if ( have_comments() ) {
        $nr = absint( get_comments_number() );

        echo '<div class="mythemes-comments">';
        echo '<h3 class="comments-title">';
        echo sprintf( _nx( '评论 (共%s条)' , '评论 (共%s条)' , $nr , 'Title before comment(s) list' , 'materialize' ) , '<strong>' . number_format_i18n( $nr ) . '</strong>' );
        echo '</h3>';
		
        // the list of comments
        echo '<ol>';

        wp_list_comments( array(
            'callback' => array( 'mythemes_comments' , 'classic' ),
            'style' => 'ul' 
        ));

        echo '</ol>';
        echo '</div>';

        // the pagination arguments
        $args = array(
            'echo'      => false,
            'prev_text' => sprintf( __( '%s 上一页' , 'materialize' ) , '<i class="materialize-icon-left-open-1"></i>' ),
            'next_text' => sprintf( __( '下一页 %s' , 'materialize' ) , '<i class="materialize-icon-right-open-1"></i>' )
        );

        $pgn = paginate_comments_links( $args );
        
        // the comments pagination
        if( !empty( $pgn ) ){
            echo '<div class="pagination aligncenter comments">';
            echo '<nav class="mythemes-nav-inline">';
            echo $pgn;
            echo '</nav>';
            echo '</div>';    
        }
        
    }
	
    // get details about current commenter ( if exists )
    $commenter = wp_get_current_commenter();

    if( esc_attr( $commenter[ 'comment_author' ] ) )
        $name = esc_attr( $commenter[ 'comment_author' ] );
    else
        $name = __( '昵称 (必填)' , 'materialize' );

    if( esc_attr( $commenter[ 'comment_author_email' ] ) )
        $email = esc_attr( $commenter[ 'comment_author_email' ] );
    else
        $email = __( 'E-mail (必填)' , 'materialize' );

    if( esc_attr( $commenter[ 'comment_author_url' ] ) )
        $web = esc_attr( $commenter[ 'comment_author_url' ] );
    else
        $web = __( '网站' , 'materialize' );

    // the fields for submit form
    $fields =  array(
        'author' =>
                    '<div class="field">' .
                    '<p class="comment-form-author input">' .
                    '<input class="required span7" value="' . $name . '" onfocus="if (this.value == \'' . __( '昵称 (必填)' , 'materialize' ). '\') {this.value = \'\';}" onblur="if (this.value == \'\' ) { this.value = \'' . __( '昵称 (必填)' , 'materialize' ) . '\';}" id="author" name="author" type="text" size="30" required=""/>' .
                    '</p>',
        'email'  => 
                    '<p class="comment-form-email input">'.
                    '<input class="required span7" value="' . $email . '" onfocus="if (this.value == \'' . __( 'E-mail (必填)' , 'materialize' ). '\') {this.value = \'\';}" onblur="if (this.value == \'\' ) { this.value = \'' . __( 'E-mail (必填)' , 'materialize' ) . '\';}" id="email" name="email" type="text" size="30" required=""/>' .
                    '</p>',
        'url'    => 
                    '<p class="comment-form-url input">'.
                    '<input class="span7" value="' . $web . '" onfocus="if (this.value == \'' . __( '网站' , 'materialize' ). '\') {this.value = \'\';}" onblur="if (this.value == \'\' ) { this.value = \'' . __( '网站' , 'materialize' ). '\';}" id="url" name="url" type="text" size="30" />' .
                    '</p></div>',
    );
    
    
    $rett  = '<div class="textarea row-fluid"><p class="comment-form-comment textarea user-not-logged-in">';
    $rett .= '<label for="comment">' . '评论内容' . '</label>';
    $rett .= '<textarea id="comment" name="comment" cols="45" rows="10" class="materialize-textarea" aria-required="true" required=""></textarea>';
    $rett .= '</p></div>';

    // the html suggestions
    if( (bool)get_theme_mod( 'mythemes-html-suggestions', true ) ){
        $rett .= '<div class="mythemes-html-suggestions">';
        $rett .= '<p class="comment-notes">' . '你可以在评论中使用以下标签' . ':</p>';
        $rett .= '<pre>';
        $rett .= htmlspecialchars( '<a href="" title=""> <abbr title=""> <acronym title=""> <b> <blockquote cite=""> <cite> <code> <del datetime=""> <em> <i> <q cite=""> <strike> <strong>' );
        $rett .= '</pre>';
        $rett .= '</div>';
    }

    // the comments form arguments
    $args = array(	
        'title_reply' => '发表评论',
        'comment_notes_after'   => '',
        'comment_notes_before'  => '<button type="submit" class="btn waves-effect waves-light submit-comment">' . '发表' . '</button><p class="comment-notes">' . '你的邮件地址仅被用来查询可能存在的头像，不会被公开显示' . '</p>',
        'logged_in_as'          => '<button type="submit" class="btn waves-effect waves-light submit-comment">' . '发表' . '</button><p class="logged-in-as">' . '你以' . ' <a href="' . esc_url( home_url( '/wp-admin/profile.php' ) ) . '">' . get_the_author_meta( 'nickname' , get_current_user_id() ) . '</a>的身份登入，<a href="' . wp_logout_url( get_permalink( $post -> ID ) ) .'" title="' . __( 'Log out of this account' , 'materialize' ) . '">' .'退出登录' . ' </a></p>',		
        'fields'                => apply_filters( 'comment_form_default_fields', $fields ),
        'comment_field'         => $rett,
        'label_submit'          => '发表'
    );

    // get the comments form
    echo '<div class="mythemes-comments">';
    comment_form( $args );
    echo '<div class="clearfix"></div>';
    echo '</div>';
    echo '</div>';
}
?>