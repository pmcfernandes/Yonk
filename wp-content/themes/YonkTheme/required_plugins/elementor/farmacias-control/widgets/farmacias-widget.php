<?php
if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

/**
 * Elementor Widget: Farmácias de Serviço.
 *
 * Embeds the farmaciasdeservico.info iframe for a given STAPE code.
 *
 * @since 1.0.0
 */
class Elementor_Farmacias_Widget extends \Elementor\Widget_Base
{
    public function get_name(): string
    {
        return 'farmacias_Widget';
    }

    public function get_title(): string
    {
        return esc_html__('Farmácias', 'yonktheme');
    }

    public function get_icon(): string
    {
        return 'eicon-code';
    }

    public function get_categories(): array
    {
        return ['general'];
    }

    public function get_keywords(): array
    {
        return ['farmacias'];
    }

    public function has_widget_inner_wrapper(): bool
    {
        return false;
    }

    protected function is_dynamic_content(): bool
    {
        return false;
    }

    protected function register_controls(): void
    {

        $this->start_controls_section(
            'content_section',
            [
                'label' => esc_html__('Content', 'yonktheme'),
                'tab' => \Elementor\Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'yonktheme'),
                'type' => \Elementor\Controls_Manager::TEXT,
                'default' => esc_html__('Farmácias de Serviço', 'yonktheme'),
            ]
        );

        $this->add_control(
            'stape',
            [
                'label' => esc_html__('STAPE', 'yonktheme'),
                'type' => \Elementor\Controls_Manager::NUMBER,
                'default' => 1106
            ]
        );

        $this->end_controls_section();

    }

    protected function render(): void
    {
        $settings = $this->get_settings_for_display();
        $title = $settings['title'];
        $stape = $settings['stape'];

        $did = '';
        $cid = '';
        if (!empty($stape)) {
            $stape = str_pad((int) $stape, 4, '0', STR_PAD_LEFT);
            $did = substr($stape, 0, 2);
            $cid = substr($stape, 0, 4);
        }

    ?>

        <div class="card farmacias-widget" style="width:100%;">
            <div class="card-body">
                <h5 class="card-title"><?php echo esc_html($title); ?></h5>
                <div class="card-body p-0">
            <?php
                if (!empty($stape)) {
            ?>
                    <iframe
                        src="https://www.farmaciasdeservico.info/farm.php?did=<?php echo esc_attr($did); ?>&cid=<?php echo esc_attr($cid); ?>&fa=&font=Arial&bgcolor=ffffff&cortitulo=222222&cordescricao=888888"
                        frameborder="0" allowtransparency="true" style="width:100%;height:400px"></iframe>
            <?php
                } else {
                    echo '<p>' . esc_html__('Preencha o STAPE para apresentar conteúdo.', 'yonktheme') . '</p>';
                }
            ?>
                </div>
            </div>
        </div>

    <?php
    }

}
