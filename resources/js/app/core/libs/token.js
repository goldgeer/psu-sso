import { JWTDecode } from "./jwt";
import { tokenStorage } from "@/config";
 
class Token {
    constructor() {
        this.tokenString = localStorage.getItem(tokenStorage);
    }

    getScopes() {
        try {
            return ["user", ...JWTDecode(localStorage.getItem(tokenStorage)).scopes] || [];
        } catch (e) {
            return [];
        }
    }

    getToken() {
        return localStorage.getItem(tokenStorage);
    }
}

export const token = new Token();
