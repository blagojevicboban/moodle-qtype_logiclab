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
 * Boolean expressions of the question builder, "S = A ^ B; C = A & B" (mirror of amd/src/engine/expression.js).
 *
 * NOT is "!" or "~", AND is "&" or "*", XOR is "^", OR is "|" or "+", with parentheses and the constants 0 and 1.
 * Precedence NOT, AND, XOR, OR. Statements are separated by ";" or a new line.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */

namespace qtype_logiclab\local;

/**
 * Parser and evaluator of Boolean expressions.
 *
 * @package    qtype_logiclab
 * @copyright  2026 Boban Blagojević
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later
 */
class expression {
    /** @var int Maximum length of the text. */
    private const MAX_LENGTH = 1000;
    /** @var int Maximum nesting depth. */
    private const MAX_DEPTH = 50;
    /** @var int Maximum number of variables of a table. */
    private const MAX_VARS = 8;
    /** @var string[] Operator characters and the operation they stand for. */
    private const OPS = ['!' => 'not', '~' => 'not', '&' => 'and', '*' => 'and', '^' => 'xor', '|' => 'or', '+' => 'or'];

    /** @var string[] Tokens of the statement being parsed. */
    private array $tokens = [];
    /** @var int Position in the tokens. */
    private int $pos = 0;
    /** @var int Current nesting depth. */
    private int $depth = 0;

    /**
     * Split a statement into tokens.
     *
     * @param string $text statement
     * @return string[]|null tokens, or null on an illegal character
     */
    private static function tokenize(string $text): ?array {
        $pattern = '/\G\s*([A-Za-z_][A-Za-z0-9_]*|[01]|[!~&*^|+()=])\s*/';
        $tokens = [];
        $offset = 0;
        while ($offset < strlen($text)) {
            if (!preg_match($pattern, $text, $m, 0, $offset) || $m[0] === '') {
                return null;
            }
            $tokens[] = $m[1];
            $offset += strlen($m[0]);
        }
        return $tokens;
    }

    /**
     * Parse "name = expression" statements.
     *
     * @param string $text statements separated by ; or new lines
     * @return array ['statements' => [['name' => string, 'ast' => array]]] or ['error' => 'syntax'|'duplicate']
     */
    public static function parse_statements(string $text): array {
        if (strlen($text) > self::MAX_LENGTH) {
            return ['error' => 'syntax'];
        }
        $parts = array_values(array_filter(array_map('trim', preg_split('/[;\n]/', $text)), fn($p) => $p !== ''));
        if (!$parts) {
            return ['error' => 'syntax'];
        }
        $statements = [];
        $names = [];
        foreach ($parts as $part) {
            $tokens = self::tokenize($part);
            if ($tokens === null || count($tokens) < 3 || !preg_match('/^[A-Za-z_]/', $tokens[0]) || $tokens[1] !== '=') {
                return ['error' => 'syntax'];
            }
            if (isset($names[$tokens[0]])) {
                return ['error' => 'duplicate'];
            }
            $names[$tokens[0]] = true;
            $parser = new self();
            $parser->tokens = array_slice($tokens, 2);
            $ast = $parser->parse();
            if ($ast === null) {
                return ['error' => 'syntax'];
            }
            $statements[] = ['name' => $tokens[0], 'ast' => $ast];
        }
        return ['statements' => $statements];
    }

    /**
     * Parse the whole token list.
     *
     * @return array|null syntax tree, or null on a syntax error
     */
    private function parse(): ?array {
        $ast = $this->or_expr();
        if ($ast === null || $this->pos !== count($this->tokens)) {
            return null;
        }
        return $ast;
    }

    /**
     * Operation of the token at the current position, if it is an operator.
     *
     * @return string|null
     */
    private function current_op(): ?string {
        return self::OPS[$this->tokens[$this->pos] ?? ''] ?? null;
    }

    /**
     * Parse a left-associative chain of one binary operation.
     *
     * @param string $op operation (and, xor or or)
     * @param callable $next parser of the operands
     * @return array|null
     */
    private function chain(string $op, callable $next): ?array {
        $left = $next();
        while ($left !== null && $this->current_op() === $op) {
            $this->pos++;
            $right = $next();
            if ($right === null) {
                return null;
            }
            $left = ['op' => $op, 'left' => $left, 'right' => $right];
        }
        return $left;
    }

    /**
     * Parse OR operands.
     *
     * @return array|null
     */
    private function or_expr(): ?array {
        return $this->chain('or', fn() => $this->xor_expr());
    }

    /**
     * Parse XOR operands.
     *
     * @return array|null
     */
    private function xor_expr(): ?array {
        return $this->chain('xor', fn() => $this->and_expr());
    }

    /**
     * Parse AND operands.
     *
     * @return array|null
     */
    private function and_expr(): ?array {
        return $this->chain('and', fn() => $this->not_expr());
    }

    /**
     * Parse a negation or an atom.
     *
     * @return array|null
     */
    private function not_expr(): ?array {
        if ($this->current_op() === 'not') {
            $this->pos++;
            if (++$this->depth > self::MAX_DEPTH) {
                return null;
            }
            $operand = $this->not_expr();
            $this->depth--;
            return $operand === null ? null : ['op' => 'not', 'operand' => $operand];
        }
        return $this->atom();
    }

    /**
     * Parse a parenthesised expression, a constant or a variable.
     *
     * @return array|null
     */
    private function atom(): ?array {
        $t = $this->tokens[$this->pos++] ?? null;
        if ($t === null) {
            return null;
        }
        if ($t === '(') {
            if (++$this->depth > self::MAX_DEPTH) {
                return null;
            }
            $inner = $this->or_expr();
            if ($inner === null || ($this->tokens[$this->pos++] ?? null) !== ')') {
                return null;
            }
            $this->depth--;
            return $inner;
        }
        if ($t === '0' || $t === '1') {
            return ['op' => 'const', 'value' => (int) $t];
        }
        if (preg_match('/^[A-Za-z_]/', $t)) {
            return ['op' => 'var', 'name' => $t];
        }
        return null;
    }

    /**
     * Collect the variable names of an expression.
     *
     * @param array $ast expression
     * @param array $into names collected so far
     * @return array
     */
    public static function variables_of(array $ast, array $into = []): array {
        if ($ast['op'] === 'var') {
            $into[$ast['name']] = true;
        } else if ($ast['op'] === 'not') {
            $into = self::variables_of($ast['operand'], $into);
        } else if ($ast['op'] !== 'const') {
            $into = self::variables_of($ast['left'], $into);
            $into = self::variables_of($ast['right'], $into);
        }
        return $into;
    }

    /**
     * Evaluate an expression.
     *
     * @param array $ast expression
     * @param array $values 0 or 1 by variable name
     * @return int
     */
    public static function evaluate(array $ast, array $values): int {
        switch ($ast['op']) {
            case 'const':
                return $ast['value'];
            case 'var':
                return $values[$ast['name']];
            case 'not':
                return 1 - self::evaluate($ast['operand'], $values);
            case 'and':
                return self::evaluate($ast['left'], $values) & self::evaluate($ast['right'], $values);
            case 'or':
                return self::evaluate($ast['left'], $values) | self::evaluate($ast['right'], $values);
            default:
                return self::evaluate($ast['left'], $values) ^ self::evaluate($ast['right'], $values);
        }
    }

    /**
     * Truth table of the statements over the listed variables (the first variable is the most significant).
     *
     * @param string $text statements
     * @param string[] $vars variable names
     * @return array ['rows' => [['in' => array, 'out' => array]]] or ['error' => 'syntax'|'duplicate'|'unknown_variable'|'limit']
     */
    public static function table(string $text, array $vars): array {
        $parsed = self::parse_statements($text);
        if (isset($parsed['error'])) {
            return ['error' => $parsed['error']];
        }
        if (count($vars) > self::MAX_VARS) {
            return ['error' => 'limit'];
        }
        $used = [];
        foreach ($parsed['statements'] as $statement) {
            $used = self::variables_of($statement['ast'], $used);
        }
        foreach (array_keys($used) as $name) {
            if (!in_array((string) $name, $vars, true)) {
                return ['error' => 'unknown_variable'];
            }
        }
        $rows = [];
        $n = count($vars);
        for ($i = 0; $i < (1 << $n); $i++) {
            $values = [];
            foreach ($vars as $idx => $name) {
                $values[$name] = ($i >> ($n - 1 - $idx)) & 1;
            }
            $out = [];
            foreach ($parsed['statements'] as $statement) {
                $out[$statement['name']] = self::evaluate($statement['ast'], $values);
            }
            $rows[] = ['in' => $values, 'out' => $out];
        }
        return ['rows' => $rows];
    }
}
