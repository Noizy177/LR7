<?php switch ($view):
    case 'power': ?>
        <form method="post" action="?view=power" data-tool>
            <input type="hidden" name="tool" value="power">
            <div class="field-grid">
                <label>Число
                    <input name="base" inputmode="decimal" placeholder="2" maxlength="64" required
                        value="<?= escape(field($_POST, 'base')) ?>">
                </label>
                <label>Степень
                    <input name="exponent" inputmode="numeric" placeholder="5" maxlength="16" required
                        value="<?= escape(field($_POST, 'exponent')) ?>">
                </label>
            </div>
            <button class="button button-primary" type="submit">Вычислить</button>
        </form>
        <?php resultPanel($response); ?>
        <?php break;
    case 'time': ?>
        <div class="time-result">
            <?php resultPanel(processTool('time', [], [])); ?>
            <form method="get" action="./" data-tool>
                <input type="hidden" name="tool" value="time">
                <input type="hidden" name="view" value="time">
                <button class="button button-secondary" type="submit">Обновить</button>
            </form>
        </div>
        <?php break;
    case 'multiples':
        numberTiles(multiplesOfThree());
        break;
    case 'parity': ?>
        <ul class="parity-list">
            <?php foreach (parityList() as $number => $description): ?>
                <li><strong><?= $number ?></strong><span><?= escape($description) ?></span></li>
            <?php endforeach; ?>
        </ul>
        <?php break;
    case 'digits':
        numberTiles(digitSequence());
        break;
    case 'regions':
        cityList(REGIONS);
        break;
    case 'letter-k':
        cityList(citiesStartingWithK(REGIONS));
        break;
    case 'transliteration':
    case 'identifier': ?>
        <div class="text-result">
            <form method="post" action="?view=<?= $view ?>" data-tool>
                <input type="hidden" name="tool" value="<?= $view ?>">
                <label>Исходный текст
                    <textarea name="text" rows="4" maxlength="4000" required placeholder="<?= $view === 'identifier' ? 'Основы языка PHP' : 'Привет, мир!' ?>">
<?= escape(field($_POST, 'text')) ?></textarea>
                </label>
                <button class="button button-primary" type="submit">Преобразовать</button>
            </form>
            <?php resultPanel($response, true); ?>
        </div>
        <?php break;
    case 'calculator': ?>
        <form method="post" action="?view=calculator" data-tool>
            <input type="hidden" name="tool" value="calculator">
            <div class="field-grid">
                <label>Первое число
                    <input name="first" inputmode="decimal" placeholder="8" maxlength="64" required
                        value="<?= escape(field($_POST, 'first')) ?>">
                </label>
                <label>Второе число
                    <input name="second" inputmode="decimal" placeholder="4" maxlength="64" required
                        value="<?= escape(field($_POST, 'second')) ?>">
                </label>
            </div>
            <div class="operation-buttons">
                <?php foreach (OPERATIONS as $operation => [$symbol, $label]): ?>
                    <button type="submit" name="operation" value="<?= $operation ?>" aria-label="<?= $label ?>" title="<?= $label ?>"><?= $symbol ?></button>
                <?php endforeach; ?>
            </div>
        </form>
        <?php resultPanel($response); ?>
        <?php break;
    case 'upload': ?>
        <form method="post" action="?view=upload" enctype="multipart/form-data" data-tool>
            <input type="hidden" name="tool" value="upload">
            <label class="file-field">Файл
                <input type="file" name="file" accept=".jpg,.jpeg,.png,.webp,.gif,.pdf,.txt" aria-describedby="upload-formats" required>
                <span id="upload-formats">JPG, PNG, WEBP, GIF, PDF и TXT до 2 МБ</span>
            </label>
            <button class="button button-primary" type="submit">Загрузить</button>
        </form>
        <?php resultPanel($response);
        break;
endswitch; ?>
