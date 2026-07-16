<?php
if ( ! defined( 'ABSPATH' ) ) exit;
?>
<div class="wrap">
    <h1>Filtro de Pagamento por Tag</h1>
    <form method="post">
        <?php wp_nonce_field( 'ptf_save_settings', 'ptf_nonce' ); ?>
        <table class="widefat fixed" style="width: 100%; max-width: 600px;">
            <thead>
                <tr>
                    <th>Tag (slug)</th>
                    <th>Gateway a remover</th>
                </tr>
            </thead>
            <tbody>
                <?php if ( ! empty( $mappings ) && is_array( $mappings ) ) : ?>
                    <?php foreach ( $mappings as $mapping ) : ?>
                        <tr>
                            <td>
                                <input type="text" name="tag[]" value="<?php echo esc_attr( isset( $mapping['tag'] ) ? $mapping['tag'] : '' ); ?>">
                            </td>
                            <td>
                                <select name="gateway[]">
                                    <?php if ( ! empty( $gateways ) && is_array( $gateways ) ) : ?>
                                        <?php foreach ( $gateways as $id => $gateway ) : ?>
                                            <option value="<?php echo esc_attr( $id ); ?>" <?php selected( isset( $mapping['gateway'] ) ? $mapping['gateway'] : '', $id ); ?>>
                                                <?php echo esc_html( isset( $gateway->title ) ? $gateway->title : $id ); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
                <tr>
                    <td>
                        <input type="text" name="tag[]" placeholder="ex: tag-exemplo">
                    </td>
                    <td>
                        <select name="gateway[]">
                            <?php if ( ! empty( $gateways ) && is_array( $gateways ) ) : ?>
                                <?php foreach ( $gateways as $id => $gateway ) : ?>
                                    <option value="<?php echo esc_attr( $id ); ?>">
                                        <?php echo esc_html( isset( $gateway->title ) ? $gateway->title : $id ); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                    </td>
                </tr>
            </tbody>
        </table>
        <p class="submit">
            <input type="submit" name="submit_ptf" class="button button-primary" value="Salvar Mapeamento">
        </p>
    </form>
</div>