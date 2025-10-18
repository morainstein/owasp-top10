# Vulnerabilidades de software OWASP 

Open Web Application Security Project 


# TOP 10:
- A01:2021 -> Broken Access Control
- A02:2021 -> Cryptographic Failures
- A03:2021 -> Injection
- A04:2021 -> Insecure Design
- A05:2021 -> Security Misconfiguration
- A06:2021 -> Vulnerable and Outdated Components
- A07:2021 -> Identification and Authentication Failures
- A08:2021 -> Software and Data Integrity Failures
- A09:2021 -> Security Logging and Monitoring Failures
- A10:2021 -> Server-Side Request Forgery (SSRF)


# OWASP 2017 vs 2021


# A01:2021 -> Broken Access Control
## Conceito
O **controle de acesso quebrado** ocorre quando as políticas que impedem usuários de agir fora de suas permissões pretendidas falham, permitindo acesso a recursos que deveriam estar privados.
## Exemplo
- Acesso direto a recursos pela URL, sem validação de autenticação e autorização
- CORS (Cross-Origin Resource Sharing)
## Solução
- Com excessão de recursos públicos: recusar acesso por padrão
- Validação de usuário antes do acesso a qualquer recurso protegido
- logs: quem fez, o que e quando
- logs de falha de acessos
- Tokens de acesso devem ser invalidados


# A02:2021 -> Cryptographic Failures
## Conceito
**Falhas criptográficas** referem-se ao uso inadequado, implementação ou gerenciamento de sistemas criptográficos, frequentemente levando à exposição de dados sensíveis. 
## Exemplo
- Senha armazenada em texto puro
- HTTP sem criptografia
  - Certificado inválido
- Alogritmos de criptografia inadequados
- Dados confidenciais armazenados em cache
- UUID invés de IDs numéricos
## Solução
- HTTPS
- Criptografar/hashear dados sensíveis armazenados
  - Criptografia nativa no banco de dados
- Não guardar dados sensíveis desnecessariamente


# A03:2021 -> Injection
## Conceito
Input de dados maliciosos diretamente na aplicação, sem passar por uma camada de sanitarização/validação 
## Exemplo
- Injeção de query SQL maliciosa
- XSS (Cross-Site Scripting)
## Solução
- Sanitizar **no backend** todos os dados recebidos por qualquer ponto de entrada da aplicação 
- Sanitizar dados à serem renderizados (vindos do banco, por exemplo)


# A04:2021 -> Insecure Design
## Conceito
- Design inseguro foca em riscos relacionados a falhas de design e arquitetura. Representa diferentes fraquezas expressas como "design de controle ausente ou ineficaz"
- Design inseguro vs implementação insegura
## Exemplo
- Fluxo de recuperação de credenciais com perguntas e respostas como "nome de solteira da mãe"
- Uma rede de cinemas permite reservas em grupo com desconto e tem um máximo de 15 participantes antes de exigir depósito. Atacantes poderiam fazer modelagem de ameaças desse fluxo e testar se conseguem reservar 600 lugares em todos os cinemas de uma vez em poucas solicitações, causando perda massiva de receita.
## Solução
- Análise profunda dos fluxos da aplicação com técnicas de modelagem de ameaças (DevSecOps)


# A05:2021 -> Security Misconfiguration
## Conceito
Configurações mal feitas ou ignoradas e serviços desnecessários
## Exemplo
Configurações incorretas como: 
- Recursos desnecessários
  - Serviços e portas abertas
- Permissões de acesso aos arquivos do sistema
- Menssagens de erro interno da aplicação
- Contas e senhas padrão
## Solução
- Hardening de todas as tecnologias utilizadas
- Segmentar a arquitetura da aplicação em componentes separados, e instaurar camadas de segurança entre os componentes
- Tratar cabeçalhos (http) de segurança 


# A06:2021 -> Vulnerable and Outdated Components
## Conceito
Componentes internos vulneráveis e desatualizados, usados em aplicações web que têm vulnerabilidades conhecidas ou não são mais suportados.
## Exemplo
- CVEs (Common Vulnerabilities and Exposures) 
## Solução
- Frequência de atualizações de segurança das tecnologias utilizadas
- Talvez haja necessidade de correções manuais

# A07:2021 -> Identification and Authentication Failures
## Conceito
Acesso a credênciais de authenticação por parte de usuário malicioso 
## Exemplo
- Brute force
- Credenciais vazadas na dark web
- Processo de recuperação de senhas fraco
- Session Hijacking
## Solução
- MFA
- Regras para senhas complexas
- Atualização e invalidação de sessões
- Session timeout


# A08:2021 -> Software and Data Integrity Failures
## Conceito
Falhas de integridade relacionam-se a código e infraestrutura que não protegem contra violações de integridade
## Exemplo
- Aplicações que dependem de plugins, bibliotecas ou módulos de fontes não confiáveis, repositórios e CDNs
- Pipeline CI/CD inseguro que pode introduzir potencial para acesso não autorizado, código malicioso ou comprometimento do sistema
- Aplicações com funcionalidade de atualização automática, onde atualizações são baixadas sem verificação de integridade suficiente
- Objetos ou dados codificados ou serializados em uma estrutura que um atacante pode ver e modificar (desserialização insegura)
## Solução
- Usar assinaturas digitais ou mecanismos similares para a integridade dos dados
- Utilização de serviços externos confiáveis
- Garantir que dados serializados não assinados ou não criptografados não sejam enviados a clientes não confiáveis sem alguma forma de verificação de integridade


# A09:2021 -> Security Logging and Monitoring Failures
## Conceito
Sem logging e monitoramento, violações não podem ser detectadas
## Exemplo
- Eventos auditáveis, como logins, logins falhos e transações de alto valor, não são registrados
- Avisos e erros não geram mensagens de log adequadas ou claras
- Logs de aplicações e APIs não são monitorados para atividade suspeita
- Logs são armazenados apenas localmente
- Limites de alerta apropriados e processos de escalação de resposta não estão em vigor
- Testes de penetração e varreduras por ferramentas DAST não acionam alertas
- A aplicação não pode detectar, escalar ou alertar para ataques ativos em tempo real ou quase real
- Há vazamento de informações tornando eventos de logging e alerta visíveis para um usuário ou atacante
## Solução
- Garantir que todos os logins, falhas de controle de acesso e validação de entrada do lado do servidor possam ser registrados com contexto de usuário suficiente
- Garantir que logs sejam gerados em formato que soluções de gerenciamento de logs possam facilmente consumir
- Garantir que dados de log sejam codificados corretamente para prevenir injeções
- Equipes DevSecOps devem estabelecer monitoramento e alerta eficazes
- Estabelecer ou adotar plano de resposta e recuperação de incidentes


# A10:2021 -> Server-Side Request Forgery (SSRF)
## Conceito
Falhas SSRF ocorrem sempre que uma aplicação web está buscando um recurso remoto sem validar a URL fornecida pelo usuário. Permite que um atacante force a aplicação a enviar uma solicitação criada para um destino inesperado, mesmo quando protegido por firewall, VPN ou outro tipo de lista de controle de acesso de rede.
## Exemplo
## Solução
- Firewall para bloquear conexões não necessárias
- IDS/IPS para monitorar, bloquear e alertar sobre tráfego incomum
- Sanitizar e validar inputs


# Recomendações gerais de segurança:
- Sanitizar e/ou validar todo e qualquer dado inputado na aplicação
  - tipos primitivos
  - JSONs, XMLs, YMLs...
  - Arquivos como: imagens, audios, videos, documentos...
- Senhas:
  - "complexas"
  - MFA
- Tecnologias utilizadas:
  - Evitar componentes desnecessários
  - Atualizações de segurança com frequência
- Logs de falhas
- Arquitetura com componentes descentralizados 
- Mínima permissividade possível
- Dados sensíveis
  - Evitar armazenar
  - Criptografar
- Contratar pentesters profissionais e certificados
