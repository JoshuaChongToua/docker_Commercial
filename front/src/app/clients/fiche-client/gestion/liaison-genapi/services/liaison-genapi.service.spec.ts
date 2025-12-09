import { TestBed } from '@angular/core/testing';

import { LiaisonGenapiService } from './liaison-genapi.service';

describe('LiaisonGenapiService', () => {
  let service: LiaisonGenapiService;

  beforeEach(() => {
    TestBed.configureTestingModule({});
    service = TestBed.inject(LiaisonGenapiService);
  });

  it('should be created', () => {
    expect(service).toBeTruthy();
  });
});
