#!/bin/bash

echo "🚀 Configurando API de Agenda de Contatos..."

# Cores para output
GREEN='\033[0;32m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

echo -e "${BLUE}1. Criando arquivo de banco de dados SQLite...${NC}"
touch database/database.sqlite
echo -e "${GREEN}✓ Banco de dados criado${NC}"

echo -e "${BLUE}2. Executando migrations...${NC}"
./vendor/bin/sail artisan migrate
echo -e "${GREEN}✓ Migrations executadas${NC}"

echo -e "${BLUE}3. Limpando cache...${NC}"
./vendor/bin/sail artisan config:clear
./vendor/bin/sail artisan cache:clear
echo -e "${GREEN}✓ Cache limpo${NC}"

echo ""
echo -e "${GREEN}✓ Setup completo!${NC}"
echo ""
echo "📋 Próximos passos:"
echo ""
echo "1. Configure as variáveis de ambiente no arquivo .env:"
echo "   - NOTIFICATION_MAIL=seu_email@example.com"
echo "   - Configurações de MAIL (SMTP)"
echo ""
echo "2. Inicie o queue worker para processar e-mails:"
echo "   ./vendor/bin/sail artisan queue:work --queue=back_emails"
echo ""
echo "3. A API estará disponível em http://localhost/api/contacts"
echo ""
echo "📖 Veja API_DOCUMENTATION.md para detalhes dos endpoints"
