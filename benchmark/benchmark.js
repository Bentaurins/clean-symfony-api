import http from 'k6/http';
import { check } from 'k6';

const route = __ENV.ROUTE;
const iterations = Number(__ENV.ITERATIONS);
const baseUrl = 'http://127.0.0.1:8001';

if (!['GET', 'POST'].includes(route)) {
    throw new Error('Invalid ROUTE');
}

export const options = {
    scenarios: {
        benchmark: {
            executor: 'per-vu-iterations',
            vus: 1,
            iterations: iterations,
            maxDuration: '30m',
        },
    },
    thresholds: {
        checks: ['rate==1'],
        http_req_failed: ['rate==0'],
    },
    summaryTrendStats: [
        'avg', 'med', 'min', 'max', 'p(95)', 'count'
    ],
    discardResponseBodies: false,
};

export default function () {
    if (route === 'GET') {
        const response = http.get(
            `${baseUrl}/login`,
            { redirects: 0 }
        );

        check(response, {
            'status 200': r => r.status === 200,
            'login form': r => /<form/i.test(r.body),
            'email field': r => /type=["']email["']/i.test(r.body),
            'password field': r => /type=["']password["']/i.test(r.body),
        });
    } else {
        const payload = JSON.stringify({
            email: 'benchmark@example.com',
            password: 'Benchmark2026!',
        });

        const response = http.post(
            `${baseUrl}/api/login`,
            payload,
            {
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                },
                redirects: 0,
            }
        );

        check(response, {
            'status 200': r => r.status === 200,
            'valid JWT structure': r => {
                try {
                    const token = r.json('accessToken');
                    return typeof token === 'string'
                        && token.split('.').length === 3
                        && token.split('.').every(p => p.length > 0);
                } catch (_) {
                    return false;
                }
            },
        });
    }
}
