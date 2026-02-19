<h2>Nova sugestão de parceiro enviada</h2>

<p><strong>Nome do parceiro:</strong> {{ $data['partner_name'] }}</p>
<p><strong>Empresa:</strong> {{ $data['company_name'] }}</p>
<p><strong>Telefone:</strong> {{ $data['telefone'] }}</p>
<p><strong>Email:</strong> {{ $data['email'] }}</p>
<p><strong>Atividade:</strong> {{ $data['atividade'] }}</p>
<p><strong>Cidade:</strong> {{ $data['city'] }}</p>
<p><strong>Província:</strong> {{ $data['provincia'] }}</p>
@if (!empty($data['obs']))
    <p><strong>Observações:</strong> {{ $data['obs'] }}</p>
@endif