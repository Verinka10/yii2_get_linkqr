<?php

use yii\helpers\Html;
use yii\helpers\Url;
use yii\web\View;

/** @var yii\web\View $this */

$this->title = 'get link';
?>

<?php echo $this->registerJs("
    $('form').on('submit', function() {
        $('form button').prop('disabled', true);
        $('#result').text('');
        var form = $(this);
        var data = form.serializeArray();
        var jsonData = {};
        $.each(data, function() { jsonData[this.name] = this.value || '' });

        const jsonString = JSON.stringify(jsonData);
        $.ajax({
            url: '" . Url::to(['/link/load-url']) ."',
            type: form.attr('method'),
            data: jsonString,
            contentType: 'application/json',
            dataType: 'json',
        })
        .done(function(data) {
            if (data.success) {
                $('#result').append('<i>Short url:</i> <a href=\''+ data.model.short+ '\'>' + data.model.short + '</a>');
                $('#result').append('<div><img width=\'300\' src=\'' + data.model.qr + '\' alt=\'QR Code>\'></div>');
                form[0].reset();
            } else {
                for(i in data.errors) $('#result').append('<i style=\'color:red;\'>' + data.errors[ i ] + '</i>');
            }
        })
        .fail(function () {
            $('#result').text('other error');
        }) 
         .always(function() {
            $('form button').prop('disabled', false);
        });
        return false;
    });
", View::POS_END, "js1");?>


<div class="site-index">
        <?= Html::beginForm('load-url') ?>
           	<?= Html::textInput('url', '', ['id' => 'input-url', 'style' => '']); ?>
    	    <?= Html::submitButton('Загрузить', ['class' => 'btn btn-primary']) ?>
        		<div id="result" style="font-size: small;"></div>
        <?= Html::endForm(); ?> 
</div>
