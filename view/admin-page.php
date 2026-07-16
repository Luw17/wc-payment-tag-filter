<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap">
    <h1>Filtro de Pagamento por Tag (Allowlist)</h1>
    <p>Adicione a tag e marque os gateways que serão <strong>PERMITIDOS</strong>. Se nenhuma tag mapeada estiver no carrinho, todos os métodos serão exibidos.</p>
    <form method="post">
        <?php wp_nonce_field( 'ptf_save_settings', 'ptf_nonce' ); ?>
        <table class="widefat fixed" style="width: 100%; max-width: 800px;">
            <thead>
                <tr>
                    <th style="width: 30%;">Tag (slug)</th>
                    <th>Gateways Permitidos</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $mappings ) && is_array( $mappings ) ) : ?>
                    <?php foreach ( $mappings as $index => $mapping ) : ?>
                        <tr>
                            <td>
                                <input type="text" name="tag[<?php echo esc_attr( $index ); ?>]" value="<?php echo esc_attr( isset( $mapping['tag'] ) ? $mapping['tag'] : '' ); ?>" style="width: 100%;">
                            </td>
                            <td>
                                <?php if ( ! empty( $gateways ) && is_array( $gateways ) ) : ?>
                                    <?php 
                                    $selected_gateways = isset( $mapping['gateways'] ) && is_array( $mapping['gateways'] ) ? $mapping['gateways'] : [];
                                    foreach ( $gateways as $id => $gateway ) : 
                                        $is_checked = in_array( $id, $selected_gateways, true );
                                    ?>
                                        <label style="display: block; margin-bottom: 5px;">
                                            <input type="checkbox" name="gateways[<?php echo esc_attr( $index ); ?>][]" value="<?php echo esc_attr( $id ); ?>" <?php checked( $is_checked, true ); ?>>
                                            <?php echo esc_html( isset( $gateway->title ) && ! empty( $gateway->title ) ? $gateway->title : $id ); ?>
                                        </label>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                
                <?php $new_index = isset( $mappings ) && is_array( $mappings ) ? count( $mappings ) : 0; ?>
                <tr>
                    <td>
                        <input type="text" name="tag[<?php echo esc_attr( $new_index ); ?>]" placeholder="Adicionar nova (ex: tag-cartao)" style="width: 100%;">
                    </td>
                    <td>
                        <?php if ( ! empty( $gateways ) && is_array( $gateways ) ) : ?>
                            <?php foreach ( $gateways as $id => $gateway ) : ?>
                                <label style="display: block; margin-bottom: 5px;">
                                    <input type="checkbox" name="gateways[<?php echo esc_attr( $new_index ); ?>][]" value="<?php echo esc_attr( $id ); ?>">
                                    <?php echo esc_html( isset( $gateway->title ) && ! empty( $gateway->title ) ? $gateway->title : $id ); ?>
                                </label>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </td>
                </tr>
            </tbody>
        </table>
        <p class="submit">
            <input type="submit" name="submit_ptf" class="button button-primary" value="Salvar Mapeamento">
        </p>
    </form>
</div>