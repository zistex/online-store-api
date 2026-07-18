import http from 'k6/http';
import { check, sleep } from 'k6';
import { Counter } from 'k6/metrics';

const successOrders = new Counter('success_orders');
const conflictOrders = new Counter('conflict_orders');
const errorOrders = new Counter('error_orders');

export const options = {
    scenarios: {
        flash_sale: {
            executor: 'shared-iterations',
            vus: 100,
            iterations: 100,
            maxDuration: '1m',
        },
    },
};

const BASE_URL = 'http://127.0.0.1:8000';
const PRODUCT_ID = 1;
const QTY = 1;

export default function () {

    const payload = JSON.stringify({
        items: [
            {
                product_id: PRODUCT_ID,
                quantity: QTY
            }
        ]
    });

    const params = {
        headers: {
            "Accept": "application/json",
            "Content-Type": "application/json"
        }
    };

    const res = http.post(
        `${BASE_URL}/api/orders`,
        payload,
        params
    );

    check(res, {
        "201 Created OR 409 Conflict": (r) =>
            r.status === 201 || r.status === 409
    });

    if (res.status === 201) {

        successOrders.add(1);

        const body = JSON.parse(res.body);

        console.log(
            `SUCCESS | Order #${body.data.id} | Total ${body.data.total_amount}`
        );

    } else if (res.status === 409) {

        conflictOrders.add(1);

        console.log("CONFLICT | Inventory exhausted");

    } else {

        errorOrders.add(1);

        console.log("============== ERROR ==============");
        console.log("Status :", res.status);
        console.log(res.body);
        console.log("==================================");
    }

    sleep(0.01);
}