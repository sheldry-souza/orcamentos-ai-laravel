/**
 * Funções de máscara para inputs
 * Disponibilizadas globalmente para uso com Alpine.js
 */

window.masks = {
    /**
     * Aplica máscara de telefone
     * Formato: (XX) XXXX-XXXX ou (XX) XXXXX-XXXX
     */
    phone(value) {
        if (!value) return '';
        value = value.replace(/\D/g, '');
        if (value.length <= 10) {
            return value.replace(/(\d{2})(\d{4})(\d{0,4})/, function(match, p1, p2, p3) {
                if (p3) return '(' + p1 + ') ' + p2 + '-' + p3;
                if (p2) return '(' + p1 + ') ' + p2;
                if (p1) return '(' + p1;
                return value;
            });
        } else {
            return value.replace(/(\d{2})(\d{5})(\d{0,4})/, function(match, p1, p2, p3) {
                if (p3) return '(' + p1 + ') ' + p2 + '-' + p3;
                if (p2) return '(' + p1 + ') ' + p2;
                if (p1) return '(' + p1;
                return value;
            });
        }
    },

    /**
     * Aplica máscara de CPF/CNPJ
     * CPF: XXX.XXX.XXX-XX
     * CNPJ: XX.XXX.XXX/XXXX-XX
     */
    document(value) {
        if (!value) return '';
        value = value.replace(/\D/g, '');
        if (value.length <= 11) {
            return value.replace(/(\d{3})(\d{3})(\d{3})(\d{0,2})/, function(match, p1, p2, p3, p4) {
                if (p4) return p1 + '.' + p2 + '.' + p3 + '-' + p4;
                if (p3) return p1 + '.' + p2 + '.' + p3;
                if (p2) return p1 + '.' + p2;
                return value;
            });
        } else {
            return value.replace(/(\d{2})(\d{3})(\d{3})(\d{4})(\d{0,2})/, function(match, p1, p2, p3, p4, p5) {
                if (p5) return p1 + '.' + p2 + '.' + p3 + '/' + p4 + '-' + p5;
                if (p4) return p1 + '.' + p2 + '.' + p3 + '/' + p4;
                if (p3) return p1 + '.' + p2 + '.' + p3;
                if (p2) return p1 + '.' + p2;
                return value;
            });
        }
    },

    /**
     * Formata valor em centavos para exibição em moeda brasileira
     * Entrada: 15000 (centavos)
     * Saída: "R$ 150,00"
     */
    formatCurrency(centavos) {
        if (!centavos && centavos !== 0) return '';
        const valor = parseInt(centavos) || 0;
        const reais = Math.floor(valor / 100);
        const centavosResto = valor % 100;
        return `R$ ${reais.toLocaleString('pt-BR')},${centavosResto.toString().padStart(2, '0')}`;
    },

    /**
     * Converte valor formatado em moeda brasileira para centavos
     * Entrada: "R$ 150,00" ou "150,00" ou "15000"
     * Saída: 15000 (centavos)
     */
    parseCurrency(value) {
        if (!value) return 0;
        // Remove tudo exceto números e vírgula
        let clean = value.toString().replace(/[^\d,]/g, '');
        // Se tem vírgula, assume formato BR (X,XX)
        if (clean.includes(',')) {
            const parts = clean.split(',');
            const reais = parts[0].replace(/\D/g, '') || '0';
            const centavos = (parts[1] || '00').padEnd(2, '0').substring(0, 2);
            return parseInt(reais + centavos) || 0;
        }
        // Se não tem vírgula, assume que já está em centavos
        return parseInt(clean.replace(/\D/g, '')) || 0;
    },

    /**
     * Aplica máscara de moeda brasileira enquanto digita
     * Formato: R$ X.XXX,XX
     */
    currency(value) {
        if (!value) return '';
        // Remove tudo exceto números
        const numbers = value.replace(/\D/g, '');
        if (!numbers) return '';
        
        // Converte para centavos e formata
        const centavos = parseInt(numbers) || 0;
        const reais = Math.floor(centavos / 100);
        const centavosResto = centavos % 100;
        
        // Formata com separadores de milhar
        const reaisFormatado = reais.toLocaleString('pt-BR');
        const centavosFormatado = centavosResto.toString().padStart(2, '0');
        
        return `R$ ${reaisFormatado},${centavosFormatado}`;
    }
};

