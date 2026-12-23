/* ---------------------------------
 * Função que faz uma requisição e
 * atualiza um board existente.
 * ---------------------------------
 *
 */

import api from "@/services/api";

const updateCard = async (cardId, payload) => {
  try {
    const response = await api.put("cards/" + cardId, payload);
    const data = response.data;

    if (data.status == 200) {
      return data;
    }

  } catch (error) {
    return {
      status: error.statusCode,
      message: error.message
    };
  }
}

export { updateCard };
