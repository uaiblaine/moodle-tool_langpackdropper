<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Admin tool "Language pack dropper" - Language pack (Brazilian Portuguese)
 *
 * @package    tool_langpackdropper
 * @copyright  2022 Alexander Bias, lern.link GmbH <alexander.bias@lernlink.de>
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

defined('MOODLE_INTERNAL') || die;

$string['eventlangpackinstalled'] = 'Pacote de idioma instalado';
$string['eventlangpackinstalled_desc'] = 'O pacote de idioma \'{$a->name}\' foi instalado a partir de {$a->url}';
$string['eventlangpackupdated'] = 'Pacote de idioma atualizado';
$string['eventlangpackupdated_desc'] = 'O pacote de idioma \'{$a->name}\' foi atualizado a partir de {$a->url}';
$string['pluginname'] = 'Distribuidor de pacotes de idioma';
$string['privacy:metadata'] = 'O plugin Distribuidor de pacotes de idioma não armazena nenhum dado pessoal.';
$string['setting_downloadtimeout'] = 'Tempo limite para baixar o pacote de idioma';
$string['setting_downloadtimeout_desc'] = 'O Moodle tentará baixar o pacote de idioma (ou os pacotes) da URL informada até atingir este tempo limite.';
$string['setting_langpackdropperstatic_desc'] = 'Com este plugin, você pode baixar pacotes de idioma que não fazem parte do pacote oficial do Moodle (isto é, que não são mantidos no AMOS, o sistema central de tradução do Moodle). Isso é especialmente útil quando você mantém um grande número de alterações de strings de idioma e quer administrá-las no seu próprio servidor de código, em vez de na interface de personalização de idioma daquela instância do Moodle. Também é útil quando você quer aplicar as mesmas alterações de strings de idioma em várias instâncias do Moodle ao mesmo tempo.';
$string['setting_langpackurls'] = 'URLs dos pacotes de idioma';
$string['setting_langpackurls_desc'] = 'Esta configuração espera uma lista dos pacotes de idioma a serem usados nesta instalação do Moodle.
Cada linha contém um pacote de idioma. A linha é formada pelo identificador do pacote de idioma e por uma URL de onde o pacote pode ser baixado. Os dois valores são separados por uma barra vertical.<br/><br/>
Por exemplo:<br/>
de_mysublangpack|https://github.com/lernlink/moodle-tool_langpackdropper/raw/main/tests/fixtures/de_droppertest_toplevel.zip
<br/><br/>
Mais informações sobre os parâmetros:
<ul>
<li><b>Identificador:</b> é o nome da pasta, dentro do diretório MOODLEDATA/lang, onde este pacote de idioma será guardado.</li>
<li><b>URL:</b> é a URL completa de onde o Moodle pode baixar um arquivo ZIP válido com o pacote de idioma. URLs de download de repositórios do Github funcionam particularmente bem.</li>
</ul>
Observe que:
<ul>
<li>Linhas de configuração com formato inválido ou URL inválida serão ignoradas silenciosamente quando as configurações forem processadas.</li>
<li>O arquivo ZIP do pacote de idioma precisa conter todos os arquivos do pacote no seu primeiro nível ou dentro de uma única subpasta. No segundo caso, a subpasta pode ter qualquer nome. Se o arquivo ZIP não atender a esses requisitos, o pacote de idioma não será processado e um erro será registrado.</li>
<li>Com esta ferramenta, o Moodle vai baixar código PHP da URL informada e executar o seu conteúdo como arquivos PHP de pacote de idioma. <em>O administrador do Moodle precisa garantir que só sejam configuradas URLs de download que não contenham nada além de arquivos de pacote de idioma. Além disso, o administrador do Moodle precisa garantir que um atacante não consiga infiltrar código malicioso no arquivo ZIP em nenhum momento no futuro.</em></li>
<li>Se você pretende usar esta ferramenta para distribuir um pacote de idioma cujo identificador é de um pacote oficial do Moodle - o que é perfeitamente possível - avalie se precisa desativar a tarefa agendada \\tool_langimport\\task\\update_langpacks_task. Isso ajudaria a evitar a interferência entre os dois mecanismos de atualização de pacotes de idioma.</li>
<li>Se você remover uma linha de configuração desta configuração, o pacote de idioma baixado não será removido automaticamente. Para remover de fato um pacote de idioma baixado, acesse a página <a href="{$a->managepage}">gerenciar pacotes de idioma</a>.</li>
</ul>';
$string['taskupdatelanguagepacks'] = 'Atualizar os pacotes de idioma distribuídos';
$string['updatedcallbacknotification'] = 'As URLs dos pacotes de idioma foram atualizadas. Uma tarefa ad hoc para baixar ou atualizar os pacotes de idioma conforme as configurações armazenadas foi agendada e será processada em breve.';
